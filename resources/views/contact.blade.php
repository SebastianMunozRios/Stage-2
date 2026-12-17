@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - ATSAJAIN EXOTIQUE</title>
    <!-- Bootstrap (chargé avant vos CSS pour que vos styles restent prioritaires) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/navbar.css">
    <link rel="stylesheet" href="/index.css">


    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
    <script type="text/javascript">
        (function(){
            // Initialisation avec votre clé publique EmailJS existante
            emailjs.init("SKSfHPnebCf9FbxQD");
        })();
    </script>

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f4f6;
        }
        .page-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }
        @keyframes apparaitre {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-box {
            background: #ffffff;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 12px;
            animation: apparaitre 0.4s ease-out;
        }
        .form-box h2 {
            font-size: 1.75rem;
            margin-bottom: 10px;
            text-align: center;
            font-weight: 700;
            color: #111;
        }
        .form-box .subtitle {
            text-align: center;
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 22px;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: #222;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 0.95rem;
            font-family: inherit;
            background-color: #fafafa;
            transition: border-color 0.2s, background-color 0.2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #000;
            background-color: #fff;
            outline: none;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 130px;
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #000000;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-submit:hover {
            background: #222222;
        }
        .btn-submit:active {
            transform: scale(0.99);
        }
        .btn-submit:disabled {
            background: #888888;
            cursor: not-allowed;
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

<div class="page-content">
    <div class="form-box">
        <h2>Contactez-nous</h2>
        <p class="subtitle">Une question ? Un partenariat ? Écrivez-nous directement.</p>

        <form id="contactForm">
            <div class="form-group">
                <label for="nom">Nom Complet</label>
                <input type="text" class="form-control" id="nom" placeholder="Votre nom et prénom" required>
            </div>
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" class="form-control" id="email" placeholder="exemple@mail.com" required>
            </div>
            <div class="form-group">
                <label for="sujet">Sujet de votre message</label>
                <select id="sujet" class="form-select" required>
                    <option value="" disabled selected>-- Sélectionnez un sujet --</option>
                    <option value="Question sur un produit">Question sur un produit</option>
                    <option value="Suivi de commande / Réservation">Suivi de commande / Réservation</option>
                    <option value="Demande de partenariat">Demande de partenariat</option>
                    <option value="Autre demande">Autre demande générale</option>
                </select>
            </div>
            <div class="form-group">
                <label for="message">Votre Message</label>
                <textarea id="message" class="form-control" placeholder="Détaillez votre demande ici..." required></textarea>
            </div>
            <button type="submit" id="submitBtn" class="btn btn-submit">Envoyer le message</button>
        </form>
    </div>
</div>

<script>
    // Reconnaissance automatique si le membre est connecté
    document.addEventListener("DOMContentLoaded", function() {
        const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
        if(currentUser) {
            if(currentUser.nickname) document.getElementById('nom').value = currentUser.nickname;
            if(currentUser.email && currentUser.email !== 'admin') document.getElementById('email').value = currentUser.email;
        }
    });

    // Gestion de la soumission du formulaire
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const submitBtn = document.getElementById('submitBtn');
        const nom = document.getElementById('nom').value.trim();
        const email = document.getElementById('email').value.trim();
        const sujet = document.getElementById('sujet').value;
        const message = document.getElementById('message').value.trim();

        // Verrouillage du bouton pendant le traitement
        submitBtn.innerText = "Envoi en cours...";
        submitBtn.disabled = true;

        // Paramètres envoyés à EmailJS
        const templateParams = {
            user_name: nom,
            user_email: email,
            user_subject: sujet,
            user_message: message
        };

        // Envoi via le service existant de votre site
        // ⚠️ Remplacer 'VOTRE_TEMPLATE_ID_CONTACT' par l'ID fourni par votre tableau EmailJS
        emailjs.send('service_ydm49xh', 'template_wmczss1', templateParams)

            .then(function(response) {
                console.log('SUCCESS!', response.status, response.text);
                alert("Votre message a été transmis avec succès à notre équipe !");

                // Remise à zéro
                document.getElementById('contactForm').reset();
                submitBtn.innerText = "Envoyer le message";
                submitBtn.disabled = false;
            }, function(error) {
                console.log('FAILED...', error);
                alert("Une erreur technique s'est produite lors de l'envoi du mail. Veuillez réessayer.");
                submitBtn.innerText = "Réessayer";
                submitBtn.disabled = false;
            });
    });
</script>

<footer class="simple-footer">
    © 2026 ATSAJAIN EXOTIQUE - Email: Sinnathuraiatsajan0@gmail.com
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endverbatim
