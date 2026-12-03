import Stripe from 'stripe';
import crypto from 'node:crypto';

// Pages du site qui contiennent les produits et leurs VRAIS prix
const PAGES = ['boissons', 'conserves-bocaux', 'epices-condiments', 'feculents-cereales',
  'fruits-legumes', 'hygiene', 'produits-frais', 'produits-menagers',
  'produits-surgeles', 'snacks-biscuits', 'viandes-proteines', 'produits'];

const erreur = (message, status = 400) => Response.json({ error: message }, { status });
const decoder = t => t.replace(/&#39;|&apos;/g, "'").replace(/&quot;/g, '"').replace(/&amp;/g, '&');
const cle = (id, nom) => `${id}|${nom}`;

// Les prix sont lus sur le site publié, jamais dans le panier envoyé par le navigateur
async function lireCatalogue(origine) {
  const catalogue = new Map();
  await Promise.all(PAGES.map(async page => {
    const reponse = await fetch(`${origine}/${page}.html`);
    if (!reponse.ok) return;
    const html = (await reponse.text()).replace(/<!--[\s\S]*?-->/g, '');
    for (const [balise] of html.matchAll(/<[a-z]+\b(?:[^>"']|"[^"]*"|'[^']*')*\bdata-price\s*=(?:[^>"']|"[^"]*"|'[^']*')*>/gi)) {
      const attr = n => {
        const m = balise.match(new RegExp(`\\bdata-${n}\\s*=\\s*(?:"([^"]*)"|'([^']*)')`, 'i'));
        return m ? decoder(m[1] ?? m[2]) : '';
      };
      const id = attr('id'), nom = attr('name'), prix = Number(attr('price'));
      if (id && nom && prix > 0) catalogue.set(cle(id, nom), { nom, centimes: Math.round(prix * 100) });
    }
  }));
  return catalogue;
}

export default async (req) => {
  if (req.method !== 'POST') return erreur('Méthode non autorisée', 405);
  try {
    const { items, client } = await req.json();
    const texte = v => String(v ?? '').trim().slice(0, 200);
    const nom = texte(client?.name), email = texte(client?.email);
    const telephone = texte(client?.phone), date = texte(client?.pickupDate);

    if (!nom || !telephone || !/^\S+@\S+\.\S+$/.test(email) || !/^\d{4}-\d{2}-\d{2}$/.test(date))
      return erreur('Informations de retrait incomplètes.');
    if (!Array.isArray(items) || items.length === 0 || items.length > 100)
      return erreur('Panier vide ou trop grand.');

    const origine = process.env.URL || new URL(req.url).origin;
    const catalogue = await lireCatalogue(origine);

    const lignes = [];
    for (const item of items) {
      const produit = catalogue.get(cle(item.id, item.name));
      const quantite = Number(item.quantity ?? 1);
      if (!produit)
        return erreur(`Le produit « ${texte(item.name)} » ne peut pas être payé par carte. Choisissez le paiement au retrait.`);
      if (!Number.isInteger(quantite) || quantite < 1 || quantite > 99)
        return erreur('Quantité invalide.');
      lignes.push({
        quantity: quantite,
        price_data: { currency: 'eur', unit_amount: produit.centimes, product_data: { name: produit.nom } }
      });
    }

    const jour = new Date().toISOString().slice(0, 10).replaceAll('-', '');
    const orderId = `ATS-${jour}-${crypto.randomBytes(4).toString('hex').toUpperCase()}`;
    const infos = { order_id: orderId, client_name: nom, client_email: email,
                    client_phone: telephone, pickup_date: date };

    const stripe = new Stripe(process.env.STRIPE_SECRET_KEY);
    const session = await stripe.checkout.sessions.create({
      mode: 'payment',
      payment_method_types: ['card'],
      customer_email: email,
      line_items: lignes,
      metadata: infos,
      payment_intent_data: { metadata: { order_id: orderId }, description: `Commande ${orderId}` },
      success_url: `${origine}/panier.html?paiement=succes&session_id={CHECKOUT_SESSION_ID}`,
      cancel_url: `${origine}/panier.html?paiement=annule`
    });
    return Response.json({ url: session.url });
  } catch (e) {
    console.error(e);
    return erreur('Impossible de démarrer le paiement. Réessayez ou payez au retrait.', 500);
  }
};
