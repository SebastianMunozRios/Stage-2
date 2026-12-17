<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Stripe\StripeClient;
use Stripe\Webhook;

class PaiementController extends Controller
{
    // Pages qui contiennent les produits et leurs vrais prix
    private const PAGES = ['boissons', 'conserves-bocaux', 'epices-condiments', 'feculents-cereales',
        'fruits-legumes', 'hygiene', 'produits-frais', 'produits-menagers',
        'produits-surgeles', 'snacks-biscuits', 'viandes-proteines', 'produits'];

    public function creer(Request $request)
    {
        $texte = fn ($v) => mb_substr(trim(is_scalar($v) ? (string) $v : ''), 0, 200);
        $nom = $texte($request->input('client.name'));
        $email = $texte($request->input('client.email'));
        $telephone = $texte($request->input('client.phone'));
        $date = $texte($request->input('client.pickupDate'));
        $items = $request->input('items');

        if (! $nom || ! $telephone || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $this->erreur('Informations de retrait incomplètes.');
        }
        if (! is_array($items) || count($items) === 0 || count($items) > 100) {
            return $this->erreur('Panier vide ou trop grand.');
        }

        try {
            // Les prix sont lus dans les vues, jamais dans le panier du navigateur
            $catalogue = $this->lireCatalogue();
            $lignes = [];

            foreach ($items as $item) {
                $produit = $catalogue[($item['id'] ?? '').'|'.($item['name'] ?? '')] ?? null;
                $quantite = filter_var($item['quantity'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);

                if (! $produit) {
                    return $this->erreur('Le produit « '.$texte($item['name'] ?? '').' » ne peut pas être payé par carte. Choisissez le paiement au retrait.');
                }
                if ($quantite === false) {
                    return $this->erreur('Quantité invalide.');
                }

                $lignes[] = [
                    'quantity' => $quantite,
                    'price_data' => ['currency' => 'eur', 'unit_amount' => $produit['centimes'], 'product_data' => ['name' => $produit['nom']]],
                ];
            }

            $commande = 'ATS-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(4)));

            $session = $this->stripe()->checkout->sessions->create([
                'mode' => 'payment',
                'allowed_payment_method_types' => ['card'],
                'customer_email' => $email,
                'line_items' => $lignes,
                'metadata' => ['order_id' => $commande, 'client_name' => $nom, 'client_email' => $email,
                    'client_phone' => $telephone, 'pickup_date' => $date],
                'payment_intent_data' => ['metadata' => ['order_id' => $commande], 'description' => "Commande $commande"],
                'success_url' => url('/panier').'?paiement=succes&session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => url('/panier').'?paiement=annule',
            ]);

            return response()->json(['url' => $session->url]);
        } catch (\Throwable $e) {
            report($e);

            return $this->erreur('Impossible de démarrer le paiement. Réessayez ou payez au retrait.', 500);
        }
    }

    public function verifier(Request $request)
    {
        $id = (string) $request->query('session_id', '');
        if (! str_starts_with($id, 'cs_')) {
            return $this->erreur('Session invalide');
        }

        try {
            $session = $this->stripe()->checkout->sessions->retrieve($id);
            if ($session->payment_status !== 'paid') {
                return response()->json(['paid' => false]);
            }

            return response()->json([
                'paid' => true,
                ...$session->metadata->toArray(),
                'total' => $this->euros($session->amount_total),
                'lines' => $this->lignesTexte($id),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return $this->erreur('Vérification impossible', 500);
        }
    }

    // Appelé par Stripe après un paiement : envoie le reçu
    public function webhook(Request $request)
    {
        try {
            $event = Webhook::constructEvent($request->getContent(),
                (string) $request->header('Stripe-Signature'), (string) config('paiement.stripe_webhook_secret'));
        } catch (\Throwable $e) {
            return response('Signature invalide', 400);
        }

        $session = $event->data->object;
        if ($event->type !== 'checkout.session.completed' || $session->payment_status !== 'paid' || empty($session->metadata['order_id'])) {
            return response('Ignoré');
        }

        $infos = $session->metadata->toArray();

        $reponse = Http::post('https://api.emailjs.com/api/v1.0/email/send', [
            'service_id' => 'service_ydm49xh',
            'template_id' => 'template_3f18zai',
            'user_id' => 'SKSfHPnebCf9FbxQD',
            'accessToken' => config('paiement.emailjs_private_key'),
            'template_params' => [
                ...$infos,
                'pickup_date' => implode('/', array_reverse(explode('-', $infos['pickup_date']))),
                'products_list' => implode("\n", $this->lignesTexte($session->id)),
                'total_price' => $this->euros($session->amount_total),
                'payment_status' => '✅ PAYÉE en ligne par carte',
            ],
        ]);

        // Un code 500 demande à Stripe de réessayer
        return $reponse->successful() ? response('OK') : response('E-mail non envoyé', 500);
    }

    private function lireCatalogue(): array
    {
        $catalogue = [];

        foreach (self::PAGES as $page) {
            $html = preg_replace('/<!--.*?-->/s', '', view($page)->render());
            preg_match_all('/<[a-z]+\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*\bdata-price\s*=(?:[^>"\']|"[^"]*"|\'[^\']*\')*>/i', $html, $balises);

            foreach ($balises[0] as $balise) {
                $attr = function (string $n) use ($balise) {
                    preg_match('/\bdata-'.$n.'\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $balise, $m);

                    return html_entity_decode(($m[1] ?? '') ?: ($m[2] ?? ''), ENT_QUOTES | ENT_HTML5);
                };
                [$id, $nom, $prix] = [$attr('id'), $attr('name'), (float) $attr('price')];

                if ($id !== '' && $nom !== '' && $prix > 0) {
                    $catalogue["$id|$nom"] = ['nom' => $nom, 'centimes' => (int) round($prix * 100)];
                }
            }
        }

        return $catalogue;
    }

    private function lignesTexte(string $sessionId): array
    {
        $lignes = $this->stripe()->checkout->sessions->allLineItems($sessionId, ['limit' => 100]);

        return array_map(fn ($l) => "{$l->description} (x{$l->quantity}) - ".$this->euros($l->amount_total), $lignes->data);
    }

    private function stripe(): StripeClient
    {
        return new StripeClient(config('paiement.stripe_secret'));
    }

    private function euros(int $centimes): string
    {
        return number_format($centimes / 100, 2, '.', '').' €';
    }

    private function erreur(string $message, int $status = 400)
    {
        return response()->json(['error' => $message], $status);
    }
}
