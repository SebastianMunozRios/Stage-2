@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration - ATSAJAIN EXOTIQUE</title>
  <link rel="stylesheet" href="/navbar.css">
  <link rel="stylesheet" href="/index.css">
  <style>
    .admin-container { max-width: 950px; margin: 40px auto; background: #fff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); text-align: left; }
    h2 { border-bottom: 3px solid #000; padding-bottom: 12px; margin-bottom: 25px; }
    .admin-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.9rem; }
    input, select { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 0.95rem; }
    .btn-publish { background: #111; color: white; border: none; padding: 14px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 1rem; }
    .product-list, .category-list { max-height: 350px; overflow-y: auto; border: 1px solid #ddd; border-radius: 6px; padding: 10px; background: #fafafa; margin-bottom: 20px; }
    .item-management { display: flex; align-items: center; justify-content: space-between; padding: 12px; border-bottom: 1px solid #eee; background: white; margin-bottom: 8px; border-radius: 4px; }
    .item-management img { width: 45px; height: 45px; object-fit: cover; border-radius: 4px; margin-right: 12px; }
    .btn-delete { background: #d93025; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
    .category-box { background: #fdfdfd; border: 1px dashed #bbb; padding: 15px; border-radius: 8px; margin-bottom: 25px; }
    h3 { margin-bottom: 10px; font-size: 1.2rem; border-bottom: 1px solid #eee; padding-bottom: 5px;}
  </style>
</head>
<body style="visibility:hidden">

  <div id="navbar"></div>

  <div class="admin-container">
    <h2>Tableau de Bord Administrateur</h2>
    
    <div class="category-box">
      <h3>📁 Ajouter une nouvelle catégorie</h3>
      <form id="add-category-form" style="display: flex; gap: 15px; align-items: flex-end; margin-bottom: 20px;">
        <div class="form-group" style="flex: 2; margin-bottom: 0;">
          <label>Nom de la catégorie</label>
          <input type="text" id="new-cat-name" placeholder="Ex: Épices Rares" required>
        </div>
        <div class="form-group" style="flex: 2; margin-bottom: 0;">
          <label>Identifiant unique (slug)</label>
          <input type="text" id="new-cat-slug" placeholder="Ex: epices-rares" required>
        </div>
        <button type="submit" class="btn-publish" style="width: auto; padding: 12px 20px;">Créer</button>
      </form>

      <h3>Liste des Catégories</h3>
      <div class="category-list" id="admin-categories-display"></div>
    </div>

    <div class="admin-grid">
      <div>
        <h3>Créer et Publier un produit</h3><br>
        <form id="add-product-form">
          <div class="form-group">
            <label>Nom du produit</label>
            <input type="text" id="prod-name" required>
          </div>
          <div class="form-group">
            <label>Prix (€)</label>
            <input type="number" step="0.01" id="prod-price" required>
          </div>
          <div class="form-group">
            <label>Catégorie cible</label>
            <select id="prod-category" required></select>
          </div>
          <div class="form-group">
            <label>Image du produit (Lien URL)</label>
            <input type="url" id="prod-image-url" placeholder="https://..." required>
          </div>
          <button type="submit" class="btn-publish">⚡ Mettre en ligne</button>
        </form>
      </div>

      <div>
        <h3>Tous les Articles en ligne</h3><br>
        <div class="product-list" id="admin-products-display"></div>
      </div>
    </div>
  </div>

  <!-- VÉRIFICATION DU RÔLE ADMIN DIRECTEMENT DANS FIRESTORE -->
  <script type="module">
    import { auth, db, onAuthStateChanged, doc, getDoc } from "/firebase.js";

    function refuser() {
      sessionStorage.removeItem('currentUser');
      alert("Accès réservé !");
      window.location.href = '/';
    }

    onAuthStateChanged(auth, async (user) => {
      if (!user) return refuser();
      try {
        const snap = await getDoc(doc(db, 'users', user.uid));
        if (!snap.exists() || snap.data().role !== 'admin') return refuser();
        // Rafraîchit les infos de session avec les vraies données
        sessionStorage.setItem('currentUser', JSON.stringify({ id: user.uid, ...snap.data() }));
        document.body.style.visibility = 'visible';
      } catch (err) {
        refuser();
      }
    });
  </script>

  <script>
    // Redirection rapide si aucune session (la vraie vérification est faite ci-dessus)
    const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
    if (!currentUser || currentUser.role !== 'admin') {
      window.location.href = '/';
    }

    // Protège contre l'injection de code dans les noms
    function esc(str) {
      return String(str ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
      }[c]));
    }

    const defaultCategories = [
      { slug: "fruits-legumes", name: "Fruits & Légumes" },
      { slug: "produits-frais", name: "Produits frais" },
      { slug: "feculents-cereales", name: "Féculents & Céréales" },
      { slug: "conserves-bocaux", name: "Conserves & Bocaux" },
      { slug: "produits-surgeles", name: "Produits Surgelés" },
      { slug: "viandes-proteines", name: "Viandes & Protéines" },
      { slug: "epices-condiments", name: "Épices & Condiments" },
      { slug: "boissons", name: "Boissons" }
    ];

    const defaultProducts = [
      { name: "Mangue Exotique", price: "2.99", category: "fruits-legumes", image: "https://images.unsplash.com/photo-1553279768-865429fa0078?w=500" },
      { name: "Riz Cassé 2X Parfumés", price: "18.50", category: "feculents-cereales", image: "https://images.unsplash.com/photo-1586201375761-83865001e31c?w=500" }
    ];

    // Produits et catégories : restent en localStorage (données du site, pas de session)
    if (!localStorage.getItem('customCategories')) {
      localStorage.setItem('customCategories', JSON.stringify(defaultCategories));
    }
    if (!localStorage.getItem('customProducts')) {
      localStorage.setItem('customProducts', JSON.stringify(defaultProducts));
    }

    const categoryForm = document.getElementById('add-category-form');
    const productForm = document.getElementById('add-product-form');
    const prodCategorySelect = document.getElementById('prod-category');
    const categoriesDisplay = document.getElementById('admin-categories-display');
    const productsDisplay = document.getElementById('admin-products-display');

    function loadCategoriesData() {
      let categories = JSON.parse(localStorage.getItem('customCategories')) || [];
      
      prodCategorySelect.innerHTML = '';
      categories.forEach(cat => {
        let opt = document.createElement('option');
        opt.value = cat.slug;
        opt.textContent = cat.name;
        prodCategorySelect.appendChild(opt);
      });

      categoriesDisplay.innerHTML = '';
      categories.forEach((cat, index) => {
        let item = document.createElement('div');
        item.className = 'item-management';
        item.innerHTML = `
          <span><strong>${esc(cat.name)}</strong> <small style="color:#888;">(${esc(cat.slug)})</small></span>
          <button class="btn-delete" onclick="deleteCategory(${index})">Supprimer</button>
        `;
        categoriesDisplay.appendChild(item);
      });
    }

    function loadProductsData() {
      let products = JSON.parse(localStorage.getItem('customProducts')) || [];
      productsDisplay.innerHTML = '';
      
      if(products.length === 0) {
        productsDisplay.innerHTML = '<p style="text-align:center; padding:20px; color:#999;">Aucun produit en ligne.</p>';
        return;
      }

      products.forEach((prod, index) => {
        let item = document.createElement('div');
        item.className = 'item-management';
        item.innerHTML = `
          <div style="display:flex; align-items:center;">
            <img src="${esc(prod.image)}" alt="">
            <div>
              <div style="font-weight:600;">${esc(prod.name)}</div>
              <div style="font-size:0.85rem; color:#666;">${esc(prod.price)} € - <span style="text-transform:uppercase; font-size:0.75rem; background:#eee; padding:2px 6px; border-radius:3px;">${esc(prod.category)}</span></div>
            </div>
          </div>
          <button class="btn-delete" onclick="deleteProduct(${index})">Supprimer</button>
        `;
        productsDisplay.appendChild(item);
      });
    }

    categoryForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const name = document.getElementById('new-cat-name').value.trim();
      const slug = document.getElementById('new-cat-slug').value.trim().toLowerCase().replace(/\s+/g, '-');

      let categories = JSON.parse(localStorage.getItem('customCategories')) || [];
      if (categories.some(c => c.slug === slug)) {
        alert("Cet identifiant (slug) existe déjà !");
        return;
      }

      categories.push({ slug: slug, name: name });
      localStorage.setItem('customCategories', JSON.stringify(categories));
      categoryForm.reset();
      loadCategoriesData();
    });

    productForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const newProd = {
        name: document.getElementById('prod-name').value.trim(),
        price: parseFloat(document.getElementById('prod-price').value).toFixed(2),
        category: document.getElementById('prod-category').value,
        image: document.getElementById('prod-image-url').value.trim()
      };

      let products = JSON.parse(localStorage.getItem('customProducts')) || [];
      products.push(newProd);
      localStorage.setItem('customProducts', JSON.stringify(products));
      productForm.reset();
      loadProductsData();
    });

    window.deleteCategory = function(index) {
      if(confirm("Voulez-vous supprimer cette catégorie ?")) {
        let categories = JSON.parse(localStorage.getItem('customCategories')) || [];
        categories.splice(index, 1);
        localStorage.setItem('customCategories', JSON.stringify(categories));
        loadCategoriesData();
      }
    }

    window.deleteProduct = function(index) {
      if(confirm("Supprimer ce produit définitivement ?")) {
        let products = JSON.parse(localStorage.getItem('customProducts')) || [];
        products.splice(index, 1);
        localStorage.setItem('customProducts', JSON.stringify(products));
        loadProductsData();
      }
    }

    loadCategoriesData();
    loadProductsData();

    fetch('/navbar.html').then(r => r.text()).then(d => {
      document.getElementById('navbar').innerHTML = d;
      if(document.getElementById('nav-admin-link')) document.getElementById('nav-admin-link').style.display = 'block';

      const authBtn = document.getElementById('nav-auth-btn');
      if (currentUser && authBtn) {
        authBtn.textContent = currentUser.nickname || 'Admin';
        authBtn.href = '/compte';
      }
    });
  </script>
</body>
</html>
@endverbatim
