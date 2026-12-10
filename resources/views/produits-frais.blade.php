@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits Frais - ATSAJAIN EXOTIQUE</title>
    <link rel="stylesheet" href="/navbar.css">
    <link rel="stylesheet" href="/index.css">
    <style>
        /* --- CONFIGURATION GENERALE --- */
        .products-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .content h1 {
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 10px;
            color: #222;
        }
        
        .content .subtitle {
            text-align: center;
            color: #666666;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        /* --- ZONE DE RECHERCHE --- */
        .search-wrapper {
            max-width: 500px;
            margin: 0 auto 40px auto;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 14px 20px 14px 45px;
            font-size: 1rem;
            border: 2px solid #ddd;
            border-radius: 30px;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.15);
        }

        .search-wrapper::before {
            content: "🔍";
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.1rem;
            color: #888;
        }

        .no-results {
            display: none;
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin-top: 40px;
        }

        /* --- GRILLE DES PRODUITS --- */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        /* --- CARTE PRODUIT --- */
        .product-card {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef0f2;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        }

        /* --- ANIMATIONS LORS DE L'AJOUT --- */
        @keyframes cardShake {
            0% { transform: translateY(-5px) translateX(0); }
            25% { transform: translateY(-5px) translateX(-4px); }
            50% { transform: translateY(-5px) translateX(4px); }
            75% { transform: translateY(-5px) translateX(-4px); }
            100% { transform: translateY(-5px) translateX(0); }
        }

        .product-card.adding-animation {
            animation: cardShake 0.4s ease-in-out;
            border-color: #28a745;
            box-shadow: 0 0 15px rgba(40, 167, 69, 0.3);
        }

        .product-image-wrapper {
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            background-color: #f9f9f9;
        }

        .product-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image-wrapper img {
            transform: scale(1.05);
        }

        .product-info {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .product-name {
            font-size: 1.15rem;
            font-weight: bold;
            color: #222;
            margin: 0 0 8px 0;
        }

        .product-price {
            font-size: 1.2rem;
            color: #000;
            font-weight: 700;
            margin-bottom: 15px;
        }

        /* --- ACTIONS --- */
        .product-actions {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f4f4f6;
            border-radius: 6px;
            padding: 4px;
        }

        .quantity-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            font-weight: bold;
            width: 32px;
            height: 32px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            transition: background 0.2s;
            border-radius: 4px;
        }

        .quantity-btn:hover {
            background: #e4e4e6;
        }

        .quantity-input {
            width: 40px;
            text-align: center;
            border: none;
            background: transparent;
            font-size: 1rem;
            font-weight: 600;
            outline: none;
        }

        .btn-add-cart {
            background: #000000;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, background-color 0.2s ease;
            width: 100%;
        }

        .btn-add-cart:hover {
            background: #222222;
        }

        /* Style temporaire du bouton pendant l'animation d'ajout */
        .btn-add-cart.success {
            background-color: #28a745 !important;
            color: white;
        }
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
  </script>

  <div class="content">
    <div class="products-container">
        
        <h1>Produits Frais</h1>
        <p class="subtitle">Découvrez notre sélection de produits frais de qualité supérieure</p>

        <div class="search-wrapper">
            <input type="text" id="productSearchBar" class="search-input" placeholder="Rechercher un produit frais...">
        </div>

        <div id="noProductsMessage" class="no-results">
            Aucun produit ne correspond à votre recherche. 😕
        </div>

        <div class="products-grid" id="productsGrid">

            <div class="product-card" data-id="frais-01" data-name="Yaourt Nature" data-price="2.50" data-img="https://www.lactalisfoodservice.fr/app/uploads/2022/07/143595-lactel-bio-nature-800-par-800.png">
                <div class="product-image-wrapper">
                    <img src="https://www.lactalisfoodservice.fr/app/uploads/2022/07/143595-lactel-bio-nature-800-par-800.png" alt="Yaourt Nature Exotique">
                </div>
                <div class="product-info">
                    <h3 class="product-name">Yaourt Nature </h3>
                    <div class="product-price">2,50 €</div>
                    <div class="product-actions">
                        <div class="quantity-selector">
                            <button class="quantity-btn minus">-</button>
                            <input type="number" class="quantity-input" value="1" min="1">
                            <button class="quantity-btn plus">+</button>
                        </div>
                        <button class="btn-add-cart">Ajouter au panier</button>
                    </div>
                </div>
            </div>

            <div class="product-card" data-id="frais-02" data-name="Fromage Frais Maison" data-price="4.99" data-img="https://img.freepik.com/photos-gratuite/fromage-blanc-frais-tranches-lait-vache-isole-fond-blanc_123827-27811.jpg?semt=ais_hybrid&w=740&q=80">
                <div class="product-image-wrapper">
                    <img src="https://img.freepik.com/photos-gratuite/fromage-blanc-frais-tranches-lait-vache-isole-fond-blanc_123827-27811.jpg?semt=ais_hybrid&w=740&q=80" alt="Fromage Frais Maison">
                </div>
                <div class="product-info">
                    <h3 class="product-name">Fromage Frais Maison</h3>
                    <div class="product-price">4,99 €</div>
                    <div class="product-actions">
                        <div class="quantity-selector">
                            <button class="quantity-btn minus">-</button>
                            <input type="number" class="quantity-input" value="1" min="1">
                            <button class="quantity-btn plus">+</button>
                        </div>
                        <button class="btn-add-cart">Ajouter au panier</button>
                    </div>
                </div>
            </div>

            <div class="product-card" data-id="frais-03" data-name="Beurre de Baratte Artisanal" data-price="3.20" data-img="https://images.unsplash.com/photo-1589985270826-4b7bb135bc9d?w=500&q=80">
                <div class="product-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1589985270826-4b7bb135bc9d?w=500&q=80" alt="Beurre de Baratte Artisanal">
                </div>
                <div class="product-info">
                    <h3 class="product-name">Beurre de Baratte Artisanal</h3>
                    <div class="product-price">3,20 €</div>
                    <div class="product-actions">
                        <div class="quantity-selector">
                            <button class="quantity-btn minus">-</button>
                            <input type="number" class="quantity-input" value="1" min="1">
                            <button class="quantity-btn plus">+</button>
                        </div>
                        <button class="btn-add-cart">Ajouter au panier</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
  </div>

  <footer class="simple-footer">
    © 2026 ATSAJAIN EXOTIQUE - Email: Sinnathuraiatsajan0@gmail.com
  </footer>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
        
        const productCards = document.querySelectorAll('.product-card');
        const productSearchBar = document.getElementById('productSearchBar');
        const noProductsMessage = document.getElementById('noProductsMessage');

        // RECHERCHE
        productSearchBar.addEventListener('input', function(e) {
            const filterText = e.target.value.toLowerCase().trim();
            let hasResults = false;

            productCards.forEach(card => {
                const productName = card.getAttribute('data-name').toLowerCase();
                if (productName.includes(filterText)) {
                    card.style.display = 'flex';
                    hasResults = true;
                } else {
                    card.style.display = 'none';
                }
            });

            noProductsMessage.style.display = hasResults ? 'none' : 'block';
        });

        // ACTIONS PRODUITS (QUANTITE & PANIER)
        productCards.forEach(card => {
            const minusBtn = card.querySelector('.minus');
            const plusBtn = card.querySelector('.plus');
            const qtyInput = card.querySelector('.quantity-input');
            const addBtn = card.querySelector('.btn-add-cart');

            minusBtn.addEventListener('click', () => {
                let currentVal = parseInt(qtyInput.value) || 1;
                if (currentVal > 1) qtyInput.value = currentVal - 1;
            });

            plusBtn.addEventListener('click', () => {
                let currentVal = parseInt(qtyInput.value) || 1;
                qtyInput.value = currentVal + 1;
            });

            qtyInput.addEventListener('change', () => {
                if (parseInt(qtyInput.value) < 1 || qtyInput.value === "") qtyInput.value = 1;
            });

            addBtn.addEventListener('click', () => {
                const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));

                if (!currentUser) {
                    alert("Vous devez être connecté pour ajouter des articles à votre panier !");
                    window.location.href = '/connexion';
                    return;
                }

                const id = card.getAttribute('data-id');
                const name = card.getAttribute('data-name');
                const price = parseFloat(card.getAttribute('data-price'));
                const img = card.getAttribute('data-img');
                const quantity = parseInt(qtyInput.value) || 1;

                const panierKey = `panier_${currentUser.nickname}`;
                let panier = JSON.parse(sessionStorage.getItem(panierKey)) || [];

                const existingProductIndex = panier.findIndex(item => item.id === id);

                if (existingProductIndex > -1) {
                    panier[existingProductIndex].quantity += quantity;
                } else {
                    panier.push({ id, name, price, img, quantity });
                }

                sessionStorage.setItem(panierKey, JSON.stringify(panier));

                // --- DECLENCHEMENT DE L'ANIMATION VISUELLE ---
                card.classList.add('adding-animation');
                addBtn.classList.add('success');
                addBtn.innerText = "✓ Ajouté !";

                // Nettoyage de l'animation après 600ms (pas de pop-up d'alerte intrusive !)
                setTimeout(() => {
                    card.classList.remove('adding-animation');
                    addBtn.classList.remove('success');
                    addBtn.innerText = "Ajouter au panier";
                    qtyInput.value = 1;
                }, 700);
            });
        });
    });






          // --- INJECTEUR AUTOMATIQUE DE PRODUITS AVEC CLONAGE DE STYLE ET ANIMATION RAPPORTÉE ---
        function chargerProduitsAdmin(categorieCible) {
            const productsGrid = document.querySelector('.products-grid');
            if (!productsGrid) return;

            // On récupère un modèle de carte existant dans ton HTML pour copier son style exact
            const modeleCard = productsGrid.querySelector('.product-card');
            if (!modeleCard) return; // Si la grille est vide, on s'arrête

            const customProducts = JSON.parse(sessionStorage.getItem('customProducts')) || [];
            const produitsFiltres = customProducts.filter(p => p.category === categorieCible);

            produitsFiltres.forEach(product => {
                // 1. On clone la carte existante pour garder 100% de ton CSS et de tes structures
                const card = modeleCard.cloneNode(true);
                
                const prodId = 'ADMIN-' + btoa(product.name).substring(0, 8);
                card.setAttribute('data-id', prodId);
                card.setAttribute('data-name', product.name);
                card.setAttribute('data-price', product.price);
                card.setAttribute('data-img', product.image);

                // 2. On remplace les infos par celles du produit admin
                const img = card.querySelector('img');
                if (img) {
                    img.src = product.image;
                    img.alt = product.name;
                }

                const nameDiv = card.querySelector('.product-name');
                if (nameDiv) nameDiv.textContent = product.name;

                const priceDiv = card.querySelector('.product-price');
                if (priceDiv) priceDiv.textContent = `${parseFloat(product.price).toFixed(2)} €`;

                // Reset de l'input quantité au cas où le clone avait une autre valeur
                const qtyInput = card.querySelector('.qty-input');
                if (qtyInput) qtyInput.value = 1;

                // 3. Réactivation des scripts JS de base (+, -, Ajouter au panier) sur ce nouveau clone
                const minusBtn = card.querySelector('.minus');
                const plusBtn = card.querySelector('.plus');
                const addBtn = card.querySelector('.add-to-cart-btn');

                if (minusBtn && qtyInput) {
                    minusBtn.replaceWith(minusBtn.cloneNode(true)); // On nettoie les anciens événements copiés
                    const newMinus = card.querySelector('.minus');
                    newMinus.addEventListener('click', () => { 
                        let v = parseInt(qtyInput.value) || 1; 
                        if (v > 1) qtyInput.value = v - 1; 
                    });
                }

                if (plusBtn && qtyInput) {
                    plusBtn.replaceWith(plusBtn.cloneNode(true));
                    const newPlus = card.querySelector('.plus');
                    newPlus.addEventListener('click', () => { 
                        qtyInput.value = (parseInt(qtyInput.value) || 1) + 1; 
                    });
                }

                if (addBtn) {
                    addBtn.replaceWith(addBtn.cloneNode(true));
                    const newAddBtn = card.querySelector('.add-to-cart-btn');
                    
                    // On lui remet son texte initial au cas où
                    newAddBtn.innerText = "Ajouter au panier";
                    newAddBtn.classList.remove('success');

                    newAddBtn.addEventListener('click', () => {
                        const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
                        if (!currentUser) { 
                            alert("Vous devez être connecté !"); 
                            window.location.href = '/connexion'; 
                            return; 
                        }

                        const id = card.getAttribute('data-id');
                        const name = card.getAttribute('data-name');
                        const price = parseFloat(card.getAttribute('data-price'));
                        const imgUrl = card.getAttribute('data-img');
                        const quantity = parseInt(qtyInput.value) || 1;
                        
                        const panierKey = `panier_${currentUser.nickname}`;
                        let panier = JSON.parse(sessionStorage.getItem(panierKey)) || [];
                        const idx = panier.findIndex(item => item.id === id);

                        if (idx > -1) {
                            panier[idx].quantity += quantity; 
                        } else {
                            panier.push({ id, name, price, img: imgUrl, quantity });
                        }
                        
                        sessionStorage.setItem(panierKey, JSON.stringify(panier));

                        // --- TON ANIMATION JAVA / CSS DE BASE RE-APPLIQUÉE ---
                        card.classList.add('adding-animation');
                        newAddBtn.classList.add('success'); 
                        newAddBtn.innerText = "✓ Ajouté !";
                        
                        setTimeout(() => { 
                            card.classList.remove('adding-animation');
                            newAddBtn.classList.remove('success'); 
                            newAddBtn.innerText = "Ajouter au panier"; 
                            qtyInput.value = 1; 
                        }, 700);
                    });
                }

                // 4. On l'injecte au tout début de ta grille
                productsGrid.insertBefore(card, productsGrid.firstChild);
            });
        }

        // Activer aussi l'affichage de l'onglet admin dans le menu de cette page
        const checkUser = JSON.parse(sessionStorage.getItem('currentUser'));
        if(checkUser && checkUser.role === 'admin' && document.getElementById('nav-admin-link')) {
            document.getElementById('nav-admin-link').style.display = 'block';
        }


        chargerProduitsAdmin('produits-frais');
  </script>
</body>
</html>
@endverbatim
