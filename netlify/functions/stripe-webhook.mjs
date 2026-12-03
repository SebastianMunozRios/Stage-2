import Stripe from 'stripe';

// Identifiants EmailJS (publics). La clé PRIVÉE reste dans les variables Netlify.
const EMAILJS_PUBLIC_KEY  = 'O2Ur0WZEA6-w8dO1i';
const EMAILJS_SERVICE_ID  = 'service_ydm49xh';
const EMAILJS_TEMPLATE_ID = 'template_3f18zai';

// Appelé par Stripe après un paiement : envoie le reçu "PAYÉ"
export default async (req) => {
  const stripe = new Stripe(process.env.STRIPE_SECRET_KEY);
  let event;
  try {
    event = stripe.webhooks.constructEvent(
      await req.text(), req.headers.get('stripe-signature'), process.env.STRIPE_WEBHOOK_SECRET);
  } catch (e) {
    return new Response('Signature invalide', { status: 400 });
  }

  const session = event.data.object;
  if (event.type !== 'checkout.session.completed' || session.payment_status !== 'paid')
    return new Response('Ignoré');

  const infos = session.metadata;
  if (!infos?.order_id) return new Response('Ignoré');

  const lignes = await stripe.checkout.sessions.listLineItems(session.id, { limit: 100 });
  const reponse = await fetch('https://api.emailjs.com/api/v1.0/email/send', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      service_id: EMAILJS_SERVICE_ID,
      template_id: EMAILJS_TEMPLATE_ID,
      user_id: EMAILJS_PUBLIC_KEY,
      accessToken: process.env.EMAILJS_PRIVATE_KEY,
      template_params: {
        ...infos,
        pickup_date: infos.pickup_date.split('-').reverse().join('/'),
        products_list: lignes.data
          .map(l => `${l.description} (x${l.quantity}) - ${(l.amount_total / 100).toFixed(2)} €`).join('\n'),
        total_price: `${(session.amount_total / 100).toFixed(2)} €`,
        payment_status: '✅ PAYÉE en ligne par carte'
      }
    })
  });

  if (!reponse.ok) {
    console.error('EmailJS', reponse.status, await reponse.text());
    return new Response('E-mail non envoyé', { status: 500 }); // Stripe réessaiera
  }
  return new Response('OK');
};
