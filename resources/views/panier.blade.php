@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - ATSAJAIN EXOTIQUE</title>
    <link rel="stylesheet" href="/navbar.css">
    <link rel="stylesheet" href="/index.css">

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
    <script type="text/javascript">
       // ⚠️ METTEZ ICI VOS 3 IDENTIFIANTS EMAILJS
       const EMAILJS_PUBLIC_KEY  = "O2Ur0WZEA6-w8dO1i";   // Account
       const EMAILJS_SERVICE_ID  = "service_ydm49xh";   // Email Services
       const EMAILJS_TEMPLATE_ID = "template_3f18zai";  // Email Templates > Settings
    </script>

    <style>
      body {
        background-color: #f4f4f6;
        font-family: 'Helvetica Neue', Arial, sans-serif;
      }
      .panier-wrapper {
        max-width: 750px;
        margin: 40px auto;
        padding: 0 20px;
      }
      .panier-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.05);
      }
      .panier-card h2 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 1.8rem;
      }

      /* --- ELEMENTS DE LA LISTE --- */
      .panier-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
        gap: 15px;
      }
      .item-img {
        width: 65px;
        height: 65px;
        object-fit: contain;
        border-radius: 8px;
        background: #fff;
        border: 1px solid #eee;
      }
      .item-details {
        flex-grow: 1;
      }
      .item-name {
        font-weight: 600;
        font-size: 1.05rem;
        margin-bottom: 4px;
      }
      .item-price {
        color: #666;
        font-size: 0.95rem;
      }

      .item-actions {
        display: flex;
        align-items: center;
        gap: 15px;
      }
      .item-qty {
        font-weight: bold;
        background: #f4f4f6;
        padding: 6px 12px;
        border-radius: 6px;
      }
      .btn-delete {
        background: none;
        border: none;
        color: #ff3b30;
        font-size: 1.1rem;
        cursor: pointer;
        padding: 5px;
        transition: transform 0.2s;
      }
      .btn-delete:hover {
        transform: scale(1.15);
      }

      .panier-total {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 2px solid #333;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.3rem;
        font-weight: bold;
      }

      .btn-checkout {
        display: block;
        width: 100%;
        background: #000;
        color: #fff;
        text-align: center;
        padding: 14px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-top: 20px;
        transition: background 0.2s;
      }
      .btn-checkout:hover {
        background: #222;
      }

      .btn-auth {
        display: inline-block;
        background: #000;
        color: #fff;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-top: 15px;
      }

      /* --- FENÊTRE POP-UP (MODALE) --- */
      .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
      }

      .modal-overlay.active {
        opacity: 1;
        pointer-events: auto;
      }

      .payment-modal {
        background: #fff;
        padding: 30px;
        border-radius: 16px;
        max-width: 480px;
        width: 90%;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        transform: translateY(20px);
        transition: transform 0.3s ease;
        max-height: 85vh;
        overflow-y: auto;
      }

      .modal-overlay.active .payment-modal {
        transform: translateY(0);
      }

      .payment-modal h3 {
        font-size: 1.4rem;
        margin-bottom: 12px;
        color: #111;
        text-align: center;
      }

      .payment-modal p {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 20px;
        text-align: center;
      }

      .btn-pay-option {
        padding: 14px;
        border-radius: 8px;
        font-size: 1.05rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
      }

      .btn-pay-online { background: #000; color: #fff; }
      .btn-pay-online:hover { background: #222; }

      /* --- STYLE DU FORMULAIRE DE RENSEIGNEMENT --- */
      .form-group {
        text-align: left;
        margin-bottom: 15px;
      }
      .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 0.9rem;
      }
      .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 1rem;
        box-sizing: border-box;
      }

      /* --- STYLE DU REÇU FIN DE COMMANDE --- */
      .receipt-box {
        background: #f8f9fa;
        border: 2px dashed #bbb;
        padding: 20px;
        border-radius: 8px;
        text-align: left;
        margin-top: 15px;
      }
      .receipt-title {
        font-size: 1.1rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px;
        text-transform: uppercase;
        color: #28a745;
      }
      .order-number {
        font-size: 1.4rem;
        font-weight: 800;
        color: #000;
        text-align: center;
        background: #fff;
        border: 1px dashed #000;
        padding: 10px;
        margin: 10px 0;
        letter-spacing: 2px;
      }

      .btn-close-modal {
        background: none;
        border: none;
        color: #aaa;
        font-size: 0.9rem;
        margin-top: 15px;
        cursor: pointer;
        text-decoration: underline;
        display: block;
        margin-left: auto;
        margin-right: auto;
      }
    </style>
</head>
<body>

  <div id="navbar"></div>
  <script>
    fetch('/navbar.html').then(r => r.text()).then(d => {
        document.getElementById('navbar').innerHTML = d;
        const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
        const authBtn = document.getElementById('nav-auth-btn');
        if (currentUser && authBtn) {
          const userPic = currentUser.profilePic || "https://picsum.photos/30";
          authBtn.innerHTML = `<img src="${userPic}" style="width:22px; height:22px; border-radius:50%; object-fit:cover; vertical-align:middle; margin-right:6px; border:1px solid #fff;"> ${currentUser.nickname}`;
          authBtn.href = '/compte';
        }
    });
  </script>

  <div class="content" id="panier-content"></div>

  <div class="modal-overlay" id="paymentModalOverlay">
      <div class="payment-modal" id="modalDynamicContent"></div>
  </div>

  <footer class="simple-footer">
    © 2026 ATSAJAIN EXOTIQUE - Email: Sinnathuraiatsajan0@gmail.com
  </footer>

  <script>
    let globalTotalText = "0.00 €";

    document.addEventListener("DOMContentLoaded", function() {
      const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
      const container = document.getElementById('panier-content');
      const modalOverlay = document.getElementById('paymentModalOverlay');

      if (!currentUser) {
        container.innerHTML = `
          <div class="panier-wrapper">
            <div class="panier-card" style="text-align: center;">
              <h2>Votre panier vous attend</h2>
              <p>Pour ajouter des articles exotiques à votre panier et passer commande, veuillez vous connecter à votre espace membre.</p>
              <a href="/connexion" class="btn-auth">Se connecter / S'inscrire</a>
            </div>
          </div>
        `;
        return;
      }

      const panierKey = `panier_${currentUser.id}`;

      // --- CORRECTION : récupère les articles enregistrés sous le pseudo par les pages produits ---
      const ancienneCle = `panier_${currentUser.nickname}`;
      const ancienPanier = JSON.parse(sessionStorage.getItem(ancienneCle)) || [];

      if (ancienneCle !== panierKey && ancienPanier.length > 0) {
        const panierActuel = JSON.parse(sessionStorage.getItem(panierKey)) || [];

        ancienPanier.forEach(item => {
          const existant = item.id && panierActuel.find(p => p.id === item.id);
          if (existant) {
            existant.quantity = (parseInt(existant.quantity) || 1) + (parseInt(item.quantity) || 1);
          } else {
            panierActuel.push(item);
          }
        });

        sessionStorage.setItem(panierKey, JSON.stringify(panierActuel));
        sessionStorage.removeItem(ancienneCle);
      }

      function renderPanier() {
        let panier = JSON.parse(sessionStorage.getItem(panierKey)) || [];

        if (panier.length === 0) {
          container.innerHTML = `
            <div class="panier-wrapper">
              <div class="panier-card" style="text-align: center;">
                <h2>Votre Panier</h2>
                <p style="color: #666; font-style: italic;">Votre panier est actuellement vide, ${currentUser.nickname}.</p>
                <a href="/produits" class="btn-auth" style="margin-top: 20px;">Découvrir nos produits</a>
              </div>
            </div>
          `;
          return;
        }

        let itemsHTML = '';
        let totalGeneral = 0;

        panier.forEach((item, index) => {
          let itemPrice = parseFloat(item.price) || 0;
          let itemQuantity = parseInt(item.quantity) || 1;
          let totalItem = itemPrice * itemQuantity;
          totalGeneral += totalItem;

          itemsHTML += `
            <div class="panier-item">
              <img src="${item.image || item.img || ''}" class="item-img" alt="${item.name}">
              <div class="item-details">
                <div class="item-name">${item.name}</div>
                <div class="item-price">${itemPrice.toFixed(2)} € x ${itemQuantity}</div>
              </div>
              <div class="item-actions">
                <div class="item-qty">Qté: ${itemQuantity}</div>
                <button class="btn-delete" data-index="${index}">🗑️</button>
              </div>
            </div>
          `;
        });

        globalTotalText = `${totalGeneral.toFixed(2)} €`;

        container.innerHTML = `
          <div class="panier-wrapper">
            <div class="panier-card">
              <h2>Votre Panier (${currentUser.nickname})</h2>
              <div class="panier-items-list">
                ${itemsHTML}
              </div>
              <div class="panier-total">
                <span>Total :</span>
                <span>${globalTotalText}</span>
              </div>
              <button class="btn-checkout" id="btn-ouvrir-paiement" style="border:none; cursor:pointer;">Procéder au paiement</button>
            </div>
          </div>
        `;

        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const itemIndex = this.getAttribute('data-index');
                let currentPanier = JSON.parse(sessionStorage.getItem(panierKey)) || [];
                currentPanier.splice(itemIndex, 1);
                sessionStorage.setItem(panierKey, JSON.stringify(currentPanier));
                renderPanier();
            });
        });

        document.getElementById('btn-ouvrir-paiement').addEventListener('click', () => {
            loadFormulaireMagasin();
            modalOverlay.classList.add('active');
        });
      }

      modalOverlay.addEventListener('click', (e) => {
          if(e.target === modalOverlay) closePaymentModal();
      });

      window.closePaymentModal = function() {
          modalOverlay.classList.remove('active');
      };

      function loadFormulaireMagasin() {
          const dynamicArea = document.getElementById('modalDynamicContent');
          const today = new Date().toISOString().split('T')[0];

          dynamicArea.innerHTML = `
              <h3>Informations de Retrait</h3>
              <p>Complétez vos coordonnées pour réserver vos articles exotiques.</p>

              <form id="magasinOrderForm">
                  <div class="form-group">
                      <label for="clientName">Nom Complet :</label>
                      <input type="text" id="clientName" value="${currentUser.nickname}" required />
                  </div>
                  <div class="form-group">
                      <label for="clientEmail">Adresse Email (pour le reçu) :</label>
                      <input type="email" id="clientEmail" placeholder="votre-email@example.com" required />
                  </div>
                  <div class="form-group">
                      <label for="clientPhone">Numéro de Téléphone :</label>
                      <input type="tel" id="clientPhone" placeholder="06 12 34 56 78" required />
                  </div>
                  <div class="form-group">
                      <label for="pickupDate">Date souhaitée de retrait :</label>
                      <input type="date" id="pickupDate" min="${today}" required />
                  </div>

                  <div class="form-group">
                      <label>Mode de paiement :</label>
                      <div><input type="radio" name="paiement" value="retrait" id="payRetrait" style="width:auto;" checked> Payer au retrait en magasin</div>
                      <div style="margin-top:8px;"><input type="radio" name="paiement" value="carte" id="payCarte" style="width:auto;"> 💳 Payer maintenant par carte</div>
                  </div>

                  <button type="submit" id="submitOrderBtn" class="btn-pay-option btn-pay-online" style="width:100%; margin-top:10px;">
                      Finaliser et Générer le Reçu
                  </button>
              </form>
              <button class="btn-close-modal" onclick="closePaymentModal()">Annuler</button>
          `;

          const bouton = document.getElementById('submitOrderBtn');
          document.getElementsByName('paiement').forEach(radio => radio.addEventListener('change', () => {
              bouton.innerText = document.getElementById('payCarte').checked
                  ? "Continuer vers le paiement sécurisé" : "Finaliser et Générer le Reçu";
          }));

          document.getElementById('magasinOrderForm').addEventListener('submit', function(e) {
              e.preventDefault();

              const submitBtn = document.getElementById('submitOrderBtn');
              submitBtn.innerText = "Envoi du mail en cours...";
              submitBtn.disabled = true;

              const name = document.getElementById('clientName').value;
              const email = document.getElementById('clientEmail').value;
              const phone = document.getElementById('clientPhone').value;
              const rawDate = document.getElementById('pickupDate').value;

              // --- PAIEMENT PAR CARTE : redirection vers la page sécurisée Stripe ---
              if (document.getElementById('payCarte').checked) {
                  payerParCarte({ name, email, phone, pickupDate: rawDate }, submitBtn);
                  return;
              }

              // Formatage de la date en français (JJ/MM/AAAA)
              const dateObj = new Date(rawDate);
              const formattedDate = dateObj.toLocaleDateString('fr-FR');

              // Numéro de suivi : date + 8 caractères aléatoires
              const maintenant = new Date();
              const jour = maintenant.getFullYear()
                  + String(maintenant.getMonth() + 1).padStart(2, '0')
                  + String(maintenant.getDate()).padStart(2, '0');
              const code = crypto.getRandomValues(new Uint32Array(1))[0]
                  .toString(16).padStart(8, '0').toUpperCase();
              const uniqueOrderID = `ATS-${jour}-${code}`;

              let panier = JSON.parse(sessionStorage.getItem(panierKey)) || [];

              let productsListHTML = "";
              let productsTextForEmail = "";

              panier.forEach(item => {
                  let line = `${item.name} (x${item.quantity || 1}) - ${(parseFloat(item.price) * (item.quantity || 1)).toFixed(2)} €`;
                  productsListHTML += `<li>${line}</li>`;
                  productsTextForEmail += `${line}\n`;
              });

              // Les paramètres sont envoyés à EmailJS
              const templateParams = {
                  client_name: name,
                  client_email: email,
                  client_phone: phone,
                  pickup_date: formattedDate, // Transmis à {{pickup_date}} dans EmailJS
                  order_id: uniqueOrderID,
                  products_list: productsTextForEmail,
                  total_price: globalTotalText,
                  payment_status: "❌ NON PAYÉE - à régler au retrait",
                  shop_email: "paymentatsajain@gmail.com"
              };

              // 1. AFFICHAGE IMMÉDIAT DU REÇU
                      dynamicArea.innerHTML = `
                          <h3>🎉 Commande Validée !</h3>
                          <p id="emailStatus">⏳ Envoi du reçu à <strong>${email}</strong>...</p>

                          <div class="receipt-box">
                              <div class="receipt-title">Ticket de Réservation</div>
                              <div><strong>Client :</strong> ${name}</div>
                              <div><strong>Téléphone :</strong> ${phone}</div>
                              <div><strong>Date de retrait :</strong> ${formattedDate}</div>
                              <hr style="border:none; border-top:1px dashed #ccc; margin:10px 0;">
                              <div style="font-weight:600; margin-bottom:5px;">Produits réservés :</div>
                              <ul style="padding-left:20px; margin:0; font-size:0.9rem; color:#444;">
                                  ${productsListHTML}
                              </ul>
                              <hr style="border:none; border-top:1px dashed #ccc; margin:10px 0;">
                              <div><strong>Montant Total :</strong> ${globalTotalText}</div>
                              <div style="color:#b62222; font-weight:bold; margin-top:5px;">❌ NON PAYÉE - à régler au retrait</div>
                              <div class="order-number">${uniqueOrderID}</div>
                              <div style="font-size:0.8rem; color:#666; text-align:center; font-style:italic;">
                                  Présentez ce numéro ou le mail en caisse le ${formattedDate} pour retirer votre commande.
                              </div>
                          </div>

                          <button class="btn-pay-option btn-pay-online" style="width:100%; margin-top:20px;" onclick="clearCartAndReload('${panierKey}')">
                              Fermer et vider le panier
                          </button>
                      `;

              // 2. ENVOI DU MAIL (client + copie boutique)
              const emailStatus = document.getElementById('emailStatus');
              const afficherEchec = (raison) => {
                  console.log('FAILED...', raison);
                  emailStatus.textContent = "⚠️ L'e-mail n'a pas pu être confirmé (" + raison + "). La boutique n'a peut-être pas reçu la commande : faites une capture de ce reçu et contactez-nous.";
                  emailStatus.style.color = '#b62222';
              };

              const delai = new Promise((_, reject) =>
                  setTimeout(() => reject(new Error("aucune réponse après 20 secondes")), 20000));

              Promise.race([
                  Promise.resolve().then(() => {
                      emailjs.init(EMAILJS_PUBLIC_KEY);
                      return emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, templateParams);
                  }),
                  delai
              ]).then(() => {
                  emailStatus.textContent = "✅ Reçu envoyé à " + email + ".";
                  emailStatus.style.color = '#28a745';
              }).catch(error => {
                  afficherEchec(error.text || error.message || "erreur inconnue");
              });
          });
      }

      async function payerParCarte(client, bouton) {
          bouton.innerText = "Redirection vers le paiement...";
          try {
              const panier = JSON.parse(sessionStorage.getItem(panierKey)) || [];
              const reponse = await fetch('/paiement/creer', {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/json' },
                  body: JSON.stringify({
                      client,
                      items: panier.map(i => ({ id: i.id, name: i.name, quantity: parseInt(i.quantity) || 1 }))
                  })
              });
              const data = await reponse.json();
              if (!reponse.ok || !data.url) throw new Error(data.error || "Paiement indisponible.");
              window.location.href = data.url;
          } catch (error) {
              alert(error instanceof SyntaxError || error instanceof TypeError
                  ? "Le paiement par carte ne fonctionne que sur le site mis en ligne." : error.message);
              bouton.innerText = "Réessayer";
              bouton.disabled = false;
          }
      }

      // --- RETOUR DE STRIPE : reçu "PAYÉE" uniquement après vérification par le serveur ---
      async function afficherRetourPaiement(sessionId) {
          const zone = document.getElementById('modalDynamicContent');
          const proteger = t => String(t).replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);
          zone.innerHTML = '<h3>⏳ Vérification du paiement...</h3>';
          modalOverlay.classList.add('active');
          try {
              const reponse = await fetch('/paiement/verifier?session_id=' + encodeURIComponent(sessionId));
              const c = await reponse.json();
              if (!reponse.ok || !c.paid) throw new Error('non confirmé');

              // Le panier est vidé une seule fois (même si la page est rechargée)
              if (!sessionStorage.getItem('paye_' + sessionId)) {
                  sessionStorage.removeItem(panierKey);
                  sessionStorage.setItem('paye_' + sessionId, '1');
                  renderPanier();
              }
              const date = proteger(c.pickup_date.split('-').reverse().join('/'));
              zone.innerHTML = `
                  <h3>🎉 Commande Payée !</h3>
                  <p>Le reçu est envoyé par e-mail à <strong>${proteger(c.client_email)}</strong>. Pensez à vérifier les spams.</p>
                  <div class="receipt-box">
                      <div class="receipt-title">Ticket de Réservation</div>
                      <div><strong>Client :</strong> ${proteger(c.client_name)}</div>
                      <div><strong>Téléphone :</strong> ${proteger(c.client_phone)}</div>
                      <div><strong>Date de retrait :</strong> ${date}</div>
                      <hr style="border:none; border-top:1px dashed #ccc; margin:10px 0;">
                      <ul style="padding-left:20px; margin:0; font-size:0.9rem; color:#444;">
                          ${c.lines.map(l => `<li>${proteger(l)}</li>`).join('')}
                      </ul>
                      <hr style="border:none; border-top:1px dashed #ccc; margin:10px 0;">
                      <div><strong>Montant Total :</strong> ${proteger(c.total)}</div>
                      <div style="color:#28a745; font-weight:bold; margin-top:5px;">✅ PAYÉE en ligne par carte</div>
                      <div class="order-number">${proteger(c.order_id)}</div>
                  </div>
                  <button class="btn-pay-option btn-pay-online" style="width:100%; margin-top:20px;" onclick="closePaymentModal()">Fermer</button>
              `;
          } catch (error) {
              zone.innerHTML = `
                  <h3>⚠️ Paiement non confirmé</h3>
                  <p>Ne payez pas une deuxième fois. Rechargez la page ou contactez la boutique.</p>
                  <button class="btn-close-modal" onclick="closePaymentModal()">Fermer</button>
              `;
          }
      }

      window.clearCartAndReload = function(key) {
          sessionStorage.removeItem(key);
          closePaymentModal();
          renderPanier();
      };

      renderPanier();

      const retour = new URLSearchParams(window.location.search);
      if (retour.get('paiement') === 'succes' && retour.get('session_id')) {
          afficherRetourPaiement(retour.get('session_id'));
      } else if (retour.get('paiement') === 'annule') {
          alert("Paiement annulé : rien n'a été validé. Votre panier est conservé.");
          history.replaceState(null, '', '/panier');
      }
    });
  </script>
</body>
</html>
@endverbatim
