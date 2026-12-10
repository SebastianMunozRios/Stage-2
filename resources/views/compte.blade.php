@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - ATSAJAIN EXOTIQUE</title>
    <link rel="stylesheet" href="/navbar.css">
    <link rel="stylesheet" href="/index.css">
    <style>
      body {
        background-color: #f4f4f6;
        font-family: 'Helvetica Neue', Arial, sans-serif;
      }
      .profile-wrapper {
        max-width: 550px;
        margin: 50px auto;
        padding: 0 20px;
      }
      .profile-card, .edit-card {
        background: #ffffff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.05);
        text-align: left;
        animation: fadeIn 0.4s ease-out;
      }
      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
      }
      .profile-header {
        display: flex;
        align-items: center;
        gap: 24px;
        margin-bottom: 30px;
      }
      .profile-pic {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        background: #f0f0f2;
        border: 3px solid #000000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      }
      .profile-meta h2 {
        margin: 0 0 4px 0;
        font-size: 1.6rem;
        font-weight: 700;
        color: #111;
        letter-spacing: -0.5px;
      }
      .profile-meta .status-badge {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        background: #f0f0f2;
        color: #333;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      
      .info-list {
        margin-bottom: 30px;
      }
      .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        border-bottom: 1px solid #f0f0f2;
        font-size: 0.95rem;
      }
      .info-item:last-child {
        border-bottom: none;
      }
      .info-label {
        font-weight: 600;
        color: #666;
      }
      .info-value {
        color: #111;
        font-weight: 500;
      }
      .bio-area {
        background: #fafafa;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #e0e0e2;
        font-style: italic;
        color: #555;
        margin: 15px 0;
        font-size: 0.9rem;
        line-height: 1.4;
      }
      
      .edit-card h2 {
        margin-bottom: 8px;
        font-size: 1.6rem;
        font-weight: 700;
        letter-spacing: -0.5px;
      }
      .edit-card .subtitle {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 30px;
      }
      .form-group {
        margin-bottom: 22px;
      }
      .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #444;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }
      .edit-card input[type="text"], .edit-card textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-sizing: border-box;
        font-size: 0.95rem;
        background: #fafafa;
        transition: all 0.2s ease;
      }
      .edit-card input[type="text"]:focus, .edit-card textarea:focus {
        outline: none;
        border-color: #000;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
      }
      .edit-card textarea { resize: vertical; height: 100px; font-family: inherit; }
      
      .file-input-container {
        position: relative;
        display: inline-block;
        width: 100%;
      }
      .file-custom-btn {
        display: block;
        background: #fafafa;
        border: 1px dashed #cccccc;
        padding: 12px;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        font-size: 0.9rem;
        color: #555;
        font-weight: 500;
        transition: all 0.2s ease;
      }
      .file-custom-btn:hover {
        border-color: #000;
        color: #000;
        background: #fdfdfd;
      }
      .edit-card input[type="file"] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
      }

      .btn {
        display: inline-block;
        width: 100%;
        padding: 14px;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        border: none;
        box-sizing: border-box;
        transition: all 0.2s ease;
        text-decoration: none;
      }
      .btn-black { background: #000000; color: #ffffff; margin-bottom: 12px; }
      .btn-black:hover { background: #222222; }
      .btn-border { background: transparent; color: #555; border: 1px solid #cccccc; }
      .btn-border:hover { color: #000; border-color: #000; background-color: #fafafa; }
      .btn-red { background: #a91d22; color: white; }
      .btn-red:hover { background: #821317; }
      
      .hidden { display: none; }
    </style>
</head>
<body>
    
  <div id="navbar"></div>
  <script>
    fetch('/navbar.html')
      .then(r => r.text())
      .then(d => {
        document.getElementById('navbar').innerHTML = d;
        const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
        const authBtn = document.getElementById('nav-auth-btn');
        const panierBtn = document.getElementById('nav-panier-btn');
        const sidebarPanierBtn = document.getElementById('sidebar-panier-btn');

        if (currentUser && currentUser.role === 'admin') {
          const adminLink = document.getElementById('nav-admin-link');
          if (adminLink) adminLink.style.display = 'block';
        }

        if (currentUser && authBtn) {
          const userPic = currentUser.profilePic || "https://picsum.photos/30";
          authBtn.innerHTML = `<img src="${userPic}" style="width:22px; height:22px; border-radius:50%; object-fit:cover; vertical-align:middle; margin-right:6px; border:1px solid #fff;"> `;
          authBtn.appendChild(document.createTextNode(currentUser.nickname));
          authBtn.href = '/compte';
        }

        const verifierAccesPanier = function(e) {
          e.preventDefault();
          if (!currentUser) {
            alert("Vous devez être connecté pour accéder à votre panier !");
            window.location.href = '/connexion';
          } else {
            window.location.href = '/panier';
          }
        };

        if (panierBtn) panierBtn.addEventListener('click', verifierAccesPanier);
        if (sidebarPanierBtn) sidebarPanierBtn.addEventListener('click', verifierAccesPanier);
      });
  </script>

  <div class="content">
    <div class="profile-wrapper" id="account-content">
    </div>
  </div>

  <script type="module">
    import { auth, db, signOut, doc, updateDoc } from "/firebase.js";

    // Protège contre l'injection de code dans le pseudo / la description
    function esc(str) {
      return String(str ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
      }[c]));
    }

    function renderProfile() {
      const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
      const container = document.getElementById('account-content');

      if (!currentUser) {
        container.innerHTML = `
          <div class="profile-card" style="text-align: center;">
            <p style="margin-bottom:20px; color:#555;">Vous devez être connecté pour accéder à cette page.</p>
            <a href="/connexion" class="btn btn-black">Se connecter / S'inscrire</a>
          </div>
        `;
        return;
      }

      const userNickname = esc(currentUser.nickname || "Utilisateur");
      const userBio = esc(currentUser.bio || "Aucune description pour le moment.");
      const userPic = currentUser.profilePic || "https://picsum.photos/100";
      const roleLabel = currentUser.role === 'admin' ? 'Administrateur' : 'Membre';

      container.innerHTML = `
        <div id="view-profile" class="profile-card">
          <div class="profile-header">
            <img src="${userPic}" alt="Photo de profil" class="profile-pic">
            <div class="profile-meta">
              <h2>${userNickname}</h2>
              <span class="status-badge">${roleLabel}</span>
            </div>
          </div>
          
          <div class="info-list">
            <div class="info-item">
              <span class="info-label">Identifiant</span>
              <span class="info-value">${userNickname}</span>
            </div>
            <div class="form-group" style="margin-top:14px; margin-bottom: 10px;">
              <span class="info-label">Description</span>
              <div class="bio-area">"${userBio}"</div>
            </div>
            <div class="info-item">
              <span class="info-label">Adresse Email</span>
              <span class="info-value">${esc(currentUser.email)}</span>
            </div>
            <div class="info-item">
              <span class="info-label">ID Unique</span>
              <span class="info-value" style="font-family:monospace; background:#f0f0f2; padding:2px 6px; border-radius:4px; font-size:0.75rem;">${esc(currentUser.id)}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Date de création</span>
              <span class="info-value">${esc(currentUser.createdAt)}</span>
            </div>
          </div>
          
          <button class="btn btn-black" onclick="showEditForm()">Modifier le compte</button>
          <button class="btn btn-border btn-red" onclick="logout()">Se déconnecter</button>
        </div>

        <div id="edit-profile" class="edit-card hidden">
          <h2>Modifier mon compte</h2>
          <p class="subtitle">Mettez à jour vos informations de profil d'utilisateur</p>
          
          <form id="form-profile-edit">
            <div class="form-group">
              <label for="edit-nickname">Identifiant (Obligatoire)</label>
              <input type="text" id="edit-nickname" value="${esc(currentUser.nickname || '')}" required placeholder="Votre nom d'affichage">
            </div>

            <div class="form-group">
              <label for="edit-bio">Description du compte</label>
              <textarea id="edit-bio" placeholder="Parlez-nous un peu de vous...">${esc(currentUser.bio || '')}</textarea>
            </div>

            <div class="form-group">
              <label>Nouvelle Photo de profil</label>
              <div class="file-input-container">
                <span class="file-custom-btn" id="file-label">📥 Choisir une image depuis votre appareil</span>
                <input type="file" id="edit-pic" accept="image/*" onchange="updateFileLabel()">
              </div>
            </div>
            
            <button type="submit" class="btn btn-black" style="margin-top:15px;">Enregistrer les modifications</button>
            <button type="button" class="btn btn-border" style="margin-top:4px;" onclick="hideEditForm()">Annuler</button>
          </form>
        </div>
      `;

      document.getElementById('form-profile-edit').addEventListener('submit', saveProfileChanges);
    }

    window.updateFileLabel = function () {
      const fileInput = document.getElementById('edit-pic');
      const label = document.getElementById('file-label');
      if (fileInput.files.length > 0) {
        label.textContent = '📸 Image sélectionnée : ' + fileInput.files[0].name;
        label.style.borderColor = "#000";
        label.style.color = "#000";
      }
    };

    window.showEditForm = function () {
      document.getElementById('view-profile').classList.add('hidden');
      document.getElementById('edit-profile').classList.remove('hidden');
    };

    window.hideEditForm = function () {
      document.getElementById('view-profile').classList.remove('hidden');
      document.getElementById('edit-profile').classList.add('hidden');
    };

    async function saveProfileChanges(e) {
      e.preventDefault();
      const cu = JSON.parse(sessionStorage.getItem('currentUser'));

      const nickname = document.getElementById('edit-nickname').value.trim();
      const bio = document.getElementById('edit-bio').value.trim();
      const pic = document.getElementById('edit-pic').files[0];

      if (!nickname) {
        alert("L'identifiant est obligatoire !");
        return;
      }

      cu.nickname = nickname;
      cu.bio = bio;

      async function finalizeSave() {
        try {
          await updateDoc(doc(db, 'users', cu.id), {
            nickname: cu.nickname,
            bio: cu.bio,
            profilePic: cu.profilePic || ''
          });
          sessionStorage.setItem('currentUser', JSON.stringify(cu));
          alert('Compte mis à jour avec succès !');
          window.location.reload();
        } catch (err) {
          alert('Erreur : ' + err.message);
        }
      }

      if (pic) {
        if (pic.size > 500 * 1024) {
          alert('Image trop lourde (500 Ko maximum).');
          return;
        }
        const reader = new FileReader();
        reader.onloadend = function () {
          cu.profilePic = reader.result;
          finalizeSave();
        };
        reader.readAsDataURL(pic);
      } else {
        finalizeSave();
      }
    }

    window.logout = async function () {
      try { await signOut(auth); } catch (e) {}
      sessionStorage.removeItem('currentUser');
      alert('Vous avez été déconnecté.');
      window.location.href = '/';
    };

    renderProfile();
  </script>

  <footer class="simple-footer">
    © 2026 ATSAJAIN EXOTIQUE - Email: Sinnathuraiatsajan0@gmail.com
  </footer>
    
</body>
</html>
@endverbatim
