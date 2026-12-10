@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boutique - ATSAJAIN EXOTIQUE</title>
    <link rel="stylesheet" href="/navbar.css">
    <link rel="stylesheet" href="/index.css">
    <style>
        /* --- ANIMATION D'APPARITION DE LA PAGE --- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        body {
            background-color: #f4f4f6;
        }

        .content {
            animation: fadeIn 0.4s ease-out;
        }

        .products-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .category-header-title {
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 30px;
            color: #222;
            text-transform: uppercase;
            font-weight: bold;
        }

        /* --- GRILLE DE PRODUITS --- */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }

        /* --- STYLE DES CARTES PRODUITS --- */
        .product-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        /* --- ANIMATION DE SECOUSSE DE LA CARTE --- */
        @keyframes shakeCard {
            0% { transform: scale(0.98) translateY(-4px); }
            25% { transform: scale(0.98) translateY(-4px) translateX(-4px); }
            75% { transform: scale(0.98) translateY(-4px) translateX(4px); }
            100% { transform: scale(0.98) translateY(-4px) translateX(0); }
        }

        .product-card.animating {
            animation: shakeCard 0.25s ease-in-out;
        }

        .product-img-wrapper {
            width: 100%;
            height: 220px;
            overflow: hidden;
            background-color: #fff;
        }

        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 10px;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-img-wrapper img {
            transform: scale(1.05);
        }

        .product-info {
            padding: 20px;
            text-align: center;
            border-top: 1px solid #f0f0f0;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
            min-height: 44px;
        }

        .product-price {
            font-size: 1.25rem;
            color: #000;
            font-weight: 700;
            margin-bottom: 15px;
        }

        /* --- BOUTON NOIR D'ORIGINE --- */
        .btn-add-cart {
            background: #000;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.4s ease, transform 0.2s ease;
            width: 100%;
        }

        .btn-add-cart:hover {
            background: #333;
        }

        /* --- ÉTAT VERT ANIMÉ DU BOUTON AU CLIC --- */
        .btn-add-cart.success-btn {
            background: #28a745 !important;
            transform: scale(0.95);
        }

        /* --- PARTICULE VOLANTE 🛒 --- */
        .flying-cart-item {
            position: fixed;
            z-index: 9999;
            font-size: 26px;
            pointer-events: none;
            transition: all 0.6s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* --- SUPER-ANIMATION DU BOUTON PANIER NAVBAR --- */
        @keyframes superCartAnim {
            0% { transform: scale(1); }
            15% { transform: scale(1.3) translateX(-6px) rotate(-15deg); color: #28a745; }
            30% { transform: scale(1.3) translateX(6px) rotate(15deg); color: #28a745; }
            45% { transform: scale(1.3) translateX(-4px) rotate(-10deg); color: #28a745; }
            60% { transform: scale(1.3) translateX(4px) rotate(10deg); color: #28a745; }
            80% { transform: scale(1.4) rotate(360deg); color: #28a745; text-shadow: 0 0 10px rgba(40, 167, 69, 0.5); }
            100% { transform: scale(1) rotate(360deg); }
        }

        .cart-super-active {
            display: inline-block;
            animation: superCartAnim 0.75s ease-in-out;
        }

        .empty-message {
            grid-column: 1 / -1;
            padding: 80px;
            text-align: center;
            color: #888;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

  <div id="navbar"></div>

  <div class="content">
      <div class="products-container">
          <h1 class="category-header-title" id="categoryTitle">Chargement...</h1>
          
          <div class="products-grid" id="productsGrid">
              <!-- Injecté par JS -->
          </div>
      </div>
  </div>

  <footer class="simple-footer">
    © 2026 ATSAJAIN EXOTIQUE - Email: Sinnathuraiatsajan0@gmail.com
  </footer>

  <script>
    const urlParams = new URLSearchParams(window.location.search);
    const catSlug = urlParams.get('cat');

    const defaultNames = {
        "fruits-legumes": "Fruits & Légumes",
        "produits-frais": "Produits frais",
        "feculents-cereales": "Féculents & Céréales",
        "conserves-bocaux": "Conserves & Bocaux",
        "produits-surgeles": "Produits Surgelés",
        "viandes-proteines": "Viandes & Protéines",
        "epices-condiments": "Épices & Condiments",
        "snacks-biscuits": "Snacks & Biscuits",
        "boissons": "Boissons",
        "produits-menagers": "Produits Ménagers",
        "hygiene": "Hygiène"
    };

    function displayPage() {
        let title = defaultNames[catSlug] || "Boutique";
        const customCats = JSON.parse(sessionStorage.getItem('customCategories')) || [];
        const foundCat = customCats.find(c => c.slug === catSlug);
        if (foundCat) title = foundCat.name;

        document.getElementById('categoryTitle').innerText = title;
        document.title = title + " - ATSAJAIN EXOTIQUE";

        const grid = document.getElementById('productsGrid');
        const allProducts = JSON.parse(sessionStorage.getItem('customProducts')) || [];
        const filtered = allProducts.filter(p => p.category === catSlug);

        if (filtered.length === 0) {
            grid.innerHTML = '<div class="empty-message">Aucun produit dans cette catégorie pour le moment. 📦</div>';
            return;
        }

        filtered.forEach(p => {
            const div = document.createElement('div');
            div.className = 'product-card';
            div.innerHTML = `
                <div class="product-img-wrapper">
                    <img src="${p.image}" alt="${p.name}">
                </div>
                <div class="product-info">
                    <div class="product-name">${p.name}</div>
                    <div class="product-price">${p.price} €</div>
                    <button class="btn-add-cart" onclick="animateAndAdd(event, '${p.name.replace(/'/g, "\\'")}', '${p.price}', '${p.image}')">
                        🛒 Ajouter au panier
                    </button>
                </div>
            `;
            grid.appendChild(div);
        });
    }

    // --- ENREGISTREMENT ET EFFETS DU CLIC ---
    window.animateAndAdd = function(event, name, price, img) {
        const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
        if(!currentUser) {
            alert("Veuillez vous connecter pour ajouter des articles au panier.");
            window.location.href = '/connexion';
            return;
        }

        const button = event.currentTarget;
        const card = button.closest('.product-card');
        const navCart = document.getElementById('nav-panier-btn');

        // Éviter les double clics frénétiques pendant l'animation
        if (button.classList.contains('success-btn')) return;

        // 1. ANIMATION DU BOUTON : Il passe au vert !
        button.classList.add('success-btn');
        button.innerHTML = '✓ Ajouté !';

        // Remise à l'état initial (Noir) après 1.5 seconde
        setTimeout(() => {
            button.classList.remove('success-btn');
            button.innerHTML = '🛒 Ajouter au panier';
        }, 1500);

        // 2. Secousse de la carte produit
        card.classList.add('animating');
        setTimeout(() => card.classList.remove('animating'), 250);

        // 3. Effet de l'émoji volant vers la navbar
        if (navCart) {
            const btnRect = button.getBoundingClientRect();
            const cartRect = navCart.getBoundingClientRect();

            const flyer = document.createElement('div');
            flyer.className = 'flying-cart-item';
            flyer.innerHTML = '🛒';
            flyer.style.left = `${btnRect.left + (btnRect.width / 2) - 13}px`;
            flyer.style.top = `${btnRect.top}px`;
            document.body.appendChild(flyer);

            requestAnimationFrame(() => {
                flyer.style.left = `${cartRect.left + (cartRect.width / 2) - 13}px`;
                flyer.style.top = `${cartRect.top}px`;
                flyer.style.transform = 'scale(0.3) rotate(720deg)';
                flyer.style.opacity = '0.1';
            });

            setTimeout(() => {
                flyer.remove();
                navCart.classList.add('cart-super-active');
                setTimeout(() => navCart.classList.remove('cart-super-active'), 750);
            }, 600);
        }

        // 4. ACTION : Sauvegarde directe pour l'affichage immédiat dans le panier
        addToCart(currentUser.id, name, price, img);
    };

    // Sauvegarde structurée dans le stockage local de l'utilisateur actif
    function addToCart(userId, name, price, img) {
        const key = `panier_${userId}`;
        let panier = JSON.parse(sessionStorage.getItem(key)) || [];
        
        // Ajout du nouvel article
        panier.push({ name: name, price: price, image: img });
        sessionStorage.setItem(key, JSON.stringify(panier));
    }

    // Charger la Navbar d'origine
    fetch('/navbar.html').then(r => r.text()).then(d => {
        document.getElementById('navbar').innerHTML = d;
        const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
        const authBtn = document.getElementById('nav-auth-btn');
        const panierBtn = document.getElementById('nav-panier-btn');
        const sidebarPanierBtn = document.getElementById('sidebar-panier-btn');

        if (currentUser && authBtn) {
          const userPic = currentUser.profilePic || "https://picsum.photos/30";
          authBtn.innerHTML = `<img src="${userPic}" style="width:22px; height:22px; border-radius:50%; object-fit:cover; vertical-align:middle; margin-right:6px; border:1px solid #fff;"> ${currentUser.nickname}`;
          authBtn.href = '/compte';
        }

        const verifierAccesPanier = function(e) {
          if (!currentUser) {
            e.preventDefault();
            alert("Vous devez être connecté pour accéder à votre panier !");
            window.location.href = '/connexion';
          } else {
            window.location.href = '/panier';
          }
        };

        if (panierBtn) panierBtn.addEventListener('click', verifierAccesPanier);
        if (sidebarPanierBtn) sidebarPanierBtn.addEventListener('click', verifierAccesPanier);
    });

    displayPage();
  </script>
</body>
</html>
@endverbatim
