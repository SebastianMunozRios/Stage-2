import Stripe from 'stripe';

// Demande à Stripe si la commande est réellement payée
export default async (req) => {
  const id = new URL(req.url).searchParams.get('session_id') || '';
  if (!id.startsWith('cs_')) return Response.json({ error: 'Session invalide' }, { status: 400 });
  try {
    const stripe = new Stripe(process.env.STRIPE_SECRET_KEY);
    const session = await stripe.checkout.sessions.retrieve(id);
    if (session.payment_status !== 'paid') return Response.json({ paid: false });
    const lignes = await stripe.checkout.sessions.listLineItems(id, { limit: 100 });
    return Response.json({
      paid: true,
      ...session.metadata,
      total: `${(session.amount_total / 100).toFixed(2)} €`,
      lines: lignes.data.map(l => `${l.description} (x${l.quantity}) - ${(l.amount_total / 100).toFixed(2)} €`)
    });
  } catch (e) {
    console.error(e);
    return Response.json({ error: 'Vérification impossible' }, { status: 500 });
  }
};
