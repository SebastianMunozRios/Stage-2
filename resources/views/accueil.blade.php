@verbatim
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil - ATSAJAIN EXOTIQUE</title>
  <link rel="stylesheet" href="/navbar.css">
  <link rel="stylesheet" href="/index.css">
  
</head>
<body>



  <div id="navbar"></div>
  <script>
    fetch('/navbar.html')
      .then(r => r.text())
      .then(d => {
        document.getElementById('navbar').innerHTML = d;
        const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
          if (currentUser && currentUser.role === 'admin') {
              const adminLink = document.getElementById('nav-admin-link');
              if (adminLink) adminLink.style.display = 'block';
          }
        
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







  <main class="hero-section">
    
    <div class="hero-text">
      <h1>Découvrez le vrai goût de l'<span>Exotique</span></h1>
      <p>Bienvenue chez ATSAJAIN EXOTIQUE.<BR>
         Plongez dans un univers culinaire unique et laissez-vous tenter par notre sélection exclusive de produits frais, d'épices rares et de saveurs authentiques venues des quatre coins du monde.</p>
      <a href="/produits" class="btn-shop">Explorer nos produits !</a>
    </div>

    <div class="hero-carousel">
      <div class="carousel-container">
        <div class="carousel-slide">
          <img src="https://img.freepik.com/photos-gratuite/pates-spaghetti-legumes-epices-isoles-blanc_2829-17588.jpg?semt=ais_hybrid&w=740&q=80" alt="Produits frais exotiques">
        </div>
        <div class="carousel-slide">
          <img src="https://img.freepik.com/photos-gratuite/pates-spaghetti-legumes-epices-isoles-blanc_2829-17589.jpg" alt="Épices et saveurs du monde">
        </div>
        <div class="carousel-slide">
          <img src="https://img.freepik.com/photos-gratuite/melange-pates-alimentaires-non-cuites-tomates-cerises-espace-copie_23-2148360750.jpg?semt=ais_hybrid&w=740&q=80" alt="Boutique Atsajain Exotique">
        </div>
      </div>
      
      <div class="carousel-dots">
        <span class="carousel-dot active" onclick="currentSlide(0)"></span>
        <span class="carousel-dot" onclick="currentSlide(1)"></span>
        <span class="carousel-dot" onclick="currentSlide(2)"></span>
      </div>
    </div>

  </main>

  <section class="map-section-horizontal">
  
  <div class="map-header-clean">
    <span class="map-sub">BOUTIQUE PHYSIQUE</span>
    <h2>ATSAJAIN EXOTIQUE</h2>
    <p class="map-addr">34 RUE D'ESTIENNE D'ORVES, 94000 CRÉTEIL</p>
  </div>
  
  <div class="map-panoramic-wrapper">
    <div class="map-panoramic-frame">
      <iframe 
        src="https://maps.google.com/maps?q=34%20RUE%20D%E2%80%99ESTIENNE%20D%E2%80%99ORVES%2094000%20CRETEIL&t=&z=15&ie=UTF-8&iwloc=&output=embed" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
    
    <div class="map-action-clean">
      <a href="https://maps.google.com/maps?q=34%20RUE%20D%E2%80%99ESTIENNE%20D%E2%80%99ORVES%2094000%20CRETEIL" target="_blank" class="btn-link-clean">
        OBTENIR L'ITINÉRAIRE
        <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
      </a>
    </div>
  </div>

</section>

  <script>
    /* --- SCRIPT DU CARROUSEL ENTIÈREMENT AUTOMATIQUE --- */
    let currentSlideIndex = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const container = document.querySelector('.carousel-container');
    const totalSlides = slides.length;

    function showSlide(index) {
      if (index < 0) {
        currentSlideIndex = totalSlides - 1;
      } else if (index >= totalSlides) {
        currentSlideIndex = 0;
      } else {
        currentSlideIndex = index;
      }
      
      const offset = -currentSlideIndex * 100;
      container.style.transform = `translateX(${offset}%)`;
      
      dots.forEach(dot => dot.classList.remove('active'));
      dots[currentSlideIndex].classList.add('active');
    }

    function nextSlide() {
      showSlide(currentSlideIndex + 1);
    }

    function currentSlide(index) {
      showSlide(index);
    }

    // Défilement automatique toutes les 4 secondes (4000ms)
    let autoSlideInterval = setInterval(nextSlide, 2000);

    // Si la souris survol le carrousel, il se met en pause pour laisser regarder l'image
    const carouselElement = document.querySelector('.hero-carousel');
    carouselElement.addEventListener('mouseenter', () => clearInterval(autoSlideInterval));
    carouselElement.addEventListener('mouseleave', () => autoSlideInterval = setInterval(nextSlide, 2000));
    
    // Initialisation forcée
    showSlide(currentSlideIndex);
  </script>




  <section class="services-container">

    <div class="service-row">
      <div class="service-media">
        <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80" alt="Faites vos courses en ligne">
      </div>
      <div class="service-info">
        <h2>Vos produits exotiques préférés, livrés chez vous ou à emporter</h2>
        <p>Plus besoin de courir partout pour trouver vos ingrédients rares. Commandez vos produits frais, vos épices du monde et vos produits d'épicerie fine en quelques clics. Choisissez le retrait rapide en magasin ou faites-vous livrer directement à domicile.</p>
        <div class="service-actions">
          <a href="/produits" class="btn-dark">Remplir mon panier</a>
          <p class="login-prompt">Déjà client ? <a href="/connexion">Connectez-vous pour commander</a></p>
        </div>
      </div>
    </div>

    <div class="service-row reverse">
      <div class="service-info">
        <h2>Cuisinez sans frontières : l’exotisme à la portée de tous</h2>
        <p>Envie de retrouver les saveurs d'un voyage ou de surprendre vos proches avec une recette inédite ? Des sauces pimentées aux riz parfumés, en passant par nos douceurs sucrées, nous dénichons les meilleurs produits du monde pour ensoleiller vos assiettes au quotidien.</p>
        <div class="service-actions alignment-left">
          <a href="/produits" class="btn-dark">Explorer nos produits</a>
          <a href="/produits" class="btn-link-discover">Voir nos nouveautés</a>
        </div>
      </div>
      <div class="service-media">
        <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=800&q=80" alt="Saveurs et épices du monde">
      </div>
    </div>

  </section>


  
  <footer class="simple-footer">
    © 2026 ATSAJAIN EXOTIQUE - Email: Sinnathuraiatsajan0@gmail.com
  </footer>

</body>
</html>
@endverbatim
