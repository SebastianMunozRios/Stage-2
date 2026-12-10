@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion / Inscription - ATSAJAIN EXOTIQUE</title>
  <link rel="stylesheet" href="/navbar.css">
  <link rel="stylesheet" href="/index.css">
  <style>
    body {
      background-color: #f4f4f6;
      font-family: 'Helvetica Neue', Arial, sans-serif;
    }
    .auth-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 80vh;
      padding: 20px;
    }
    .auth-card {
      background: #ffffff;
      width: 100%;
      max-width: 420px;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
      border: 1px solid rgba(0, 0, 0, 0.05);
      animation: fadeIn 0.4s ease-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .auth-card h2 {
      margin-bottom: 30px;
      font-size: 1.8rem;
      font-weight: 700;
      color: #111111;
      text-align: center;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-size: 0.9rem;
      font-weight: 600;
      color: #444444;
    }
    .form-group input {
      width: 100%;
      padding: 12px 16px;
      font-size: 0.95rem;
      border: 1px solid #dddddd;
      border-radius: 8px;
      background-color: #fafafa;
      transition: all 0.2s ease;
      box-sizing: border-box;
    }
    .form-group input:focus {
      outline: none;
      border-color: #111111;
      background-color: #ffffff;
      box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
    }
    .btn-auth {
      width: 100%;
      padding: 14px;
      background-color: #111111;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s ease;
      margin-top: 10px;
    }
    .btn-auth:hover {
      background-color: #222222;
    }
    .btn-auth:disabled {
      opacity: 0.6;
      cursor: wait;
    }
    .auth-switch {
      text-align: center;
      margin-top: 25px;
      font-size: 0.9rem;
      color: #666666;
    }
    .auth-switch a {
      color: #111111;
      text-decoration: none;
      font-weight: 600;
    }
    .auth-switch a:hover {
      text-decoration: underline;
    }
    .hidden {
      display: none;
    }
  </style>
</head>
<body>

  <div id="navbar"></div>

  <div class="auth-wrapper">
    <div id="login-card" class="auth-card">
      <h2>Connexion</h2>
      <form id="form-login">
        <div class="form-group">
          <label for="login-email">Adresse email</label>
          <input type="email" id="login-email" required placeholder="exemple@mail.com">
        </div>
        <div class="form-group">
          <label for="login-password">Mot de passe</label>
          <input type="password" id="login-password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn-auth">Se connecter</button>
      </form>
      <div class="auth-switch">
        Nouveau sur le site ? <a href="#" onclick="toggleAuth(); return false;">Créer un compte</a>
      </div>
    </div>

    <div id="register-card" class="auth-card hidden">
      <h2>Inscription</h2>
      <form id="form-register">
        <div class="form-group">
          <label for="register-nickname">Nom d'utilisateur / Pseudo</label>
          <input type="text" id="register-nickname" required placeholder="MonPseudo">
        </div>
        <div class="form-group">
          <label for="register-email">Adresse email</label>
          <input type="email" id="register-email" required placeholder="exemple@mail.com">
        </div>
        <div class="form-group">
          <label for="register-password">Mot de passe (6 caractères minimum)</label>
          <input type="password" id="register-password" required minlength="6" placeholder="••••••••">
        </div>
        <button type="submit" class="btn-auth">Créer mon compte</button>
      </form>
      <div class="auth-switch">
        Déjà un compte ? <a href="#" onclick="toggleAuth(); return false;">Se connecter</a>
      </div>
    </div>
  </div>

  <footer class="simple-footer">
    © 2026 ATSAJAIN EXOTIQUE - Email: Sinnathuraiatsajan0@gmail.com
  </footer>

  <script type="module">
    import {
      auth, db,
      createUserWithEmailAndPassword, signInWithEmailAndPassword,
      setPersistence, browserSessionPersistence,
      doc, setDoc, getDoc
    } from "/firebase.js";

    // --- NAVBAR ---
    fetch('/navbar.html')
      .then(r => r.text())
      .then(d => {
        document.getElementById('navbar').innerHTML = d;
        const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
        const authBtn = document.getElementById('nav-auth-btn');
        if (currentUser && authBtn) {
          const userPic = currentUser.profilePic || "https://picsum.photos/30";
          authBtn.innerHTML = `<img src="${userPic}" style="width:22px; height:22px; border-radius:50%; object-fit:cover; vertical-align:middle; margin-right:6px; border:1px solid #fff;"> `;
          authBtn.appendChild(document.createTextNode(currentUser.nickname));
          authBtn.href = '/compte';
        }
      });

    // --- BASCULE CONNEXION / INSCRIPTION ---
    window.toggleAuth = function () {
      document.getElementById('login-card').classList.toggle('hidden');
      document.getElementById('register-card').classList.toggle('hidden');
    };

    // La session est liée à l'onglet : elle se ferme quand on ferme l'onglet
    await setPersistence(auth, browserSessionPersistence);

    // --- INSCRIPTION ---
    document.getElementById('form-register').addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = e.target.querySelector('button');
      btn.disabled = true;

      const nickname = document.getElementById('register-nickname').value.trim();
      const email = document.getElementById('register-email').value.trim();
      const password = document.getElementById('register-password').value;

      try {
        const cred = await createUserWithEmailAndPassword(auth, email, password);
        const profile = {
          nickname: nickname,
          email: email,
          bio: '',
          profilePic: '',
          role: 'client',
          createdAt: new Date().toLocaleDateString('fr-FR')
        };
        await setDoc(doc(db, 'users', cred.user.uid), profile);
        sessionStorage.setItem('currentUser', JSON.stringify({ id: cred.user.uid, ...profile }));
        alert('Compte créé avec succès !');
        window.location.href = '/compte';
      } catch (err) {
        if (err.code === 'auth/email-already-in-use') alert('Cet email est déjà utilisé !');
        else if (err.code === 'auth/weak-password') alert('Mot de passe trop court (6 caractères minimum).');
        else if (err.code === 'auth/invalid-email') alert('Adresse email invalide.');
        else alert('Erreur : ' + err.message);
        btn.disabled = false;
      }
    });

    // --- CONNEXION ---
    document.getElementById('form-login').addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = e.target.querySelector('button');
      btn.disabled = true;

      const email = document.getElementById('login-email').value.trim();
      const password = document.getElementById('login-password').value;

      try {
        const cred = await signInWithEmailAndPassword(auth, email, password);
        const snap = await getDoc(doc(db, 'users', cred.user.uid));
        if (!snap.exists()) {
          alert("Profil introuvable pour ce compte.");
          btn.disabled = false;
          return;
        }
        const profile = snap.data();
        sessionStorage.setItem('currentUser', JSON.stringify({ id: cred.user.uid, ...profile }));
        window.location.href = profile.role === 'admin' ? '/admin' : '/compte';
      } catch (err) {
        alert('Email ou mot de passe incorrect.');
        btn.disabled = false;
      }
    });
  </script>
</body>
</html>
@endverbatim
