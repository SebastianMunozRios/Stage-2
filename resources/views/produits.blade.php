@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits - ATSAJAIN EXOTIQUE</title>
    <link rel="stylesheet" href="/navbar.css">
    <link rel="stylesheet" href="/index.css">
    <style>
        /* --- CONFIGURATION GENERALE --- */
        .categories-container {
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

        /* Icône de loupe en CSS */
        .search-wrapper::before {
            content: "🔍";
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.1rem;
            color: #888;
        }

        /* Message si aucun résultat n'est trouvé */
        .no-results {
            display: none;
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin-top: 40px;
        }

        /* --- CONFIGURATION DE LA GRILLE --- */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        /* --- STYLE DES CARTES CARRÉES --- */
        .category-card {
            position: relative;
            background-color: #000;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            display: flex;
            aspect-ratio: 1 / 1;
            transition: transform 0.3s ease, box-shadow 0.3s ease, opacity 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        }

        /* --- IMAGES ET EFFET FONCÉ --- */
        .category-image-wrapper {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .category-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(55%); 
            transition: transform 0.5s ease, filter 0.5s ease;
        }

        .category-card:hover .category-image-wrapper img {
            transform: scale(1.08);
            filter: brightness(70%);
        }

        /* --- LETTRES AU MILIEU --- */
        .category-title {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #ffffff;
            font-size: 1.25rem;
            font-weight: bold;
            text-align: center;
            width: 90%;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
            pointer-events: none;
            z-index: 2;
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
    <div class="categories-container">
        
        <h1>Nos Catégories</h1>

        <div class="search-wrapper">
            <input type="text" id="searchBar" class="search-input" placeholder="Rechercher une catégorie...">
        </div>

        <div id="noResultsMessage" class="no-results">
            Aucune catégorie ne correspond à votre recherche. 😕
        </div>

        <div class="categories-grid" id="categoriesGrid">

            <a href="/details-categorie?cat=fruits-legumes" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://img.freepik.com/photos-gratuite/fruits-colores-delicieux-frais-murs-juteux-bureau-blanc_179666-169.jpg?semt=ais_hybrid&w=740&q=80" alt="Fruits et légumes">
                </div>
                <div class="category-title">Fruits et légumes</div>
            </a>

            <a href="/details-categorie?cat=produits-frais" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://media.istockphoto.com/id/155373465/fr/photo/assortiment-de-plus-courantes-des-produits-laitiers-sur-fond-blanc.jpg?s=612x612&w=0&k=20&c=RJxq7SP49PzIYY6ldXq7_MuwhuYRmL84hJ3SnDfnSs4=" alt="Produits frais">
                </div>
                <div class="category-title">Produits frais</div>
            </a>

            <a href="/details-categorie?cat=feculents-cereales" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://acteurdemasante.lu/wp-content/uploads/2020/01/HopitalKirchberg_MaladiesRenales_Hemodialyse_Feculents.jpg" alt="Féculents et céréales">
                </div>
                <div class="category-title">Féculents et céréales</div>
            </a>

            <a href="/details-categorie?cat=conserves-bocaux" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://png.pngtree.com/background/20231005/original/pngtree-assortment-of-vegetables-in-glass-jars-placed-in-pots-against-white-picture-image_5351200.jpg" alt="Conserves et bocaux">
                </div>
                <div class="category-title">Conserves et bocaux</div>
            </a>

            <a href="/details-categorie?cat=produits-surgeles" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://www.natureo-bio.fr/wp-content/uploads/2017/07/Surgeles-Bio-lechoix.jpg" alt="Produits surgelés">
                </div>
                <div class="category-title">Produits surgelés</div>
            </a>

            <a href="/details-categorie?cat=viandes-proteines" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://img.magnific.com/photos-premium/viande-mouton-isolee_181303-255.jpg?semt=ais_hybrid&w=740&q=80" alt="Viandes et protéines">
                </div>
                <div class="category-title">Viandes et protéines</div>
            </a>

            <a href="/details-categorie?cat=epices-condiments" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://img.freepik.com/photos-premium/close-up-bonbons-fond-blanc_1612040-2176.jpg?semt=ais_hybrid&w=740&q=80" alt="Épices et condiments">
                </div>
                <div class="category-title">Épices et condiments</div>
            </a>

            <a href="/snacks-biscuits" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://png.pngtree.com/thumb_back/fh260/background/20240620/pngtree-round-cookies-on-a-white-background-round-cracker-image_15800660.jpg" alt="Snacks et biscuits">
                </div>
                <div class="category-title">Snacks et biscuits</div>
            </a>

            <a href="/details-categorie?cat=boissons" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://images.stockcake.com/public/e/8/a/e8a4b7ca-0a41-4be3-acda-9a94f8d2ba81_large/colorful-fizzy-drinks-stockcake.jpg" alt="Boissons">
                </div>
                <div class="category-title">Boissons</div>
            </a>

            <a href="/details-categorie?cat=produits-menagers" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://t3.ftcdn.net/jpg/01/13/53/72/360_F_113537260_cIZWpufaeCjt8FAuTL1VTiQPRROamQYE.jpg" alt="Produits ménagers">
                </div>
                <div class="category-title">Produits ménagers</div>
            </a>

            <a href="/details-categorie?cat=hygiene" class="category-card">
                <div class="category-image-wrapper">
                    <img src="https://thumbs.dreamstime.com/b/produits-d-hygi%C3%A8ne-savon-brosse-%C3%A0-dents-et-p%C3%A2te-luffa-serviette-d-isolement-sur-le-fond-blanc-91156156.jpg" alt="Hygiène">
                </div>
                <div class="category-title">Hygiène</div>
            </a>

        </div>
    </div>
  </div>

  <footer class="simple-footer">
    © 2026 ATSAJAIN EXOTIQUE - Email: Sinnathuraiatsajan0@gmail.com
  </footer>

  <script>
    // --- INJECTION DES NOUVELLES CATÉGORIES UNIQUEMENT ---
    function loadCustomCategories() {
        const grid = document.getElementById('categoriesGrid');
        
        // Liste des slugs déjà présents dans le HTML fixe pour éviter de les dupliquer
        const slugsExistants = [
            "fruits-legumes", "produits-frais", "feculents-cereales", 
            "conserves-bocaux", "produits-surgeles", "viandes-proteines", 
            "epices-condiments", "boissons", "produits-menagers", "hygiene"
        ];
        
        const customCategories = JSON.parse(sessionStorage.getItem('customCategories')) || [];
        
        customCategories.forEach(cat => {
            // Si la catégorie issue du sessionStorage n'est pas encore affichée en dur, on l'ajoute !
            if (!slugsExistants.includes(cat.slug)) {
                const newCard = document.createElement('a');
                newCard.href = `/details-categorie?cat=${cat.slug}`;
                newCard.className = 'category-card';
                newCard.innerHTML = `
                    <div class="category-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=400&q=80" alt="${cat.name}">
                    </div>
                    <div class="category-title">${cat.name}</div>
                `;
                grid.appendChild(newCard);
            }
        });
    }

    loadCustomCategories();

    // --- BARRE DE RECHERCHE D'ORIGINE ---
    const searchBar = document.getElementById('searchBar');
    const noResultsMessage = document.getElementById('noResultsMessage');

    searchBar.addEventListener('input', function(e) {
      const filterText = e.target.value.toLowerCase().trim();
      let hasResults = false;
      const allCards = document.querySelectorAll('.category-card');

      allCards.forEach(card => {
        const categoryName = card.querySelector('.category-title').textContent.toLowerCase();

        if (categoryName.includes(filterText)) {
          card.style.display = 'flex';
          hasResults = true;
        } else {
          card.style.display = 'none';
        }
      });

      if (hasResults) {
        noResultsMessage.style.display = 'none';
      } else {
        noResultsMessage.style.display = 'block';
      }
    });
  </script>
    
</body>
</html>
@endverbatim
