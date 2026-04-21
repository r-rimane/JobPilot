<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bungee&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- FontAwesome pour les icônes CRUD -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JobPilot - Offres d\'emploi')</title>

    <style>
/* ========================
   PALETTE DE COULEURS
======================== */
:root {
    --marron: #4B2E2E;
    --marron-clair: #8B5E3C;
    --saumon: #F4A896;
    --saumon-clair: #FDE2D8;
    --beige: #FAF3F0;
}

/* ========================
   GLOBAL
======================== */
* { 
    margin: 0; 
    padding: 0; 
    box-sizing: border-box; 
    font-family: 'Bungee', sans-serif; 
}
body { 
    background-color: var(--saumon-clair); 
    display: flex; 
    flex-direction: column; 
    min-height: 100vh; 
    color: var(--marron); 
}

/* ========================
   HEADER
======================== */
header {
    background: var(--saumon-clair);
    padding: 15px 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header .logo img { 
    height: 80px; 
    width: auto; 
    margin: 10px 20px; 
}
nav ul { 
    list-style: none; 
    display: flex; 
}
nav ul li {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px 15px;
    text-decoration: none;
    color: var(--marron);
    font-weight: 600;
    font-size: 18px;
    transition: background 0.3s, color 0.3s;
}
nav ul li a {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px 15px;
    text-decoration: none;
    color: var(--marron);
    font-weight: 600;
    font-size: 18px;
    transition: background 0.3s, color 0.3s;
}
nav ul li a:hover { 
    background: var(--marron); 
    color: white; 
    border-radius: 20px;
}


/* ========================
   FOOTER
======================== */
footer {
    background-color: var(--marron);
    color: #f8f8f8;
    text-align: center;
    padding: 20px;
    margin-top: auto;
}

/* ========================
   HERO
======================== */
.hero { 
    padding: 70px 20px; 
    background: var(--marron); 
    text-align: center; 
}
.hero h2 {
    font-size: clamp(2.5rem, 8vw, 6rem);
    font-family: 'Bungee', sans-serif;
    color: var(--saumon-clair);
    margin-bottom: 15px;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 1.2s ease forwards;
}
.hero p { 
    color: var(--saumon-clair); 
    font-size: 1.2rem; 
    animation: fadeIn 1.5s ease forwards; 
}
@keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

/* ========================
   OFFRES (Index + Cartes)
======================== */
.offers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
}
.offer-card {
    background-color: rgb(226, 198, 175);
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    padding: 25px;
    min-height: 280px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.offer-card:hover { 
    transform: translateY(-5px); 
    box-shadow: 0 12px 24px rgba(0,0,0,0.15); 
}
.offer-card h3 { 
    font-size: 1.4rem; 
    color: var(--marron); 
    margin-bottom: 8px; 
    font-weight: 600; 
}
.offer-card .entreprise { 
    font-size: 1rem; 
    font-weight: 500; 
    color: var(--marron-clair); 
    margin-bottom: 6px; 
}
.offer-card .details { 
    font-size: 0.95rem; 
    color: #666; 
    margin-bottom: 15px; 
}

/* Icônes CRUD */
.offer-card .crud-icons {
    margin-top: auto;
    display: flex;
    gap: 15px;
    justify-content: center;
    align-items: center;
}
.offer-card .crud-icons a, 
.offer-card .crud-icons button {
    color: var(--marron);
    font-size: 1.2rem;
    background: none;
    border: none;
    cursor: pointer;
    transition: color 0.3s, transform 0.2s;
}
.offer-card .crud-icons a:hover,
.offer-card .crud-icons button:hover {
    color: var(--marron-clair);
    transform: scale(1.1);
}

/* ========================
   ENTREPRISES
======================== */
.entreprises-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
}
.entreprise-card {
    background-color: rgb(226, 198, 175);
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    padding: 25px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.entreprise-card:hover { 
    transform: translateY(-5px); 
    box-shadow: 0 12px 24px rgba(0,0,0,0.15); 
}
.entreprise-card h3 { 
    font-size: 1.4rem; 
    color: var(--marron); 
    margin-bottom: 8px; 
    font-weight: 600; 
}
.entreprise-card .secteur { 
    font-size: 1rem; 
    font-weight: 500; 
    color: var(--marron-clair); 
    margin-bottom: 6px; 
}
.entreprise-card .localisation { 
    font-size: 0.95rem; 
    color: #666; 
    margin-bottom: 15px; 
}
.entreprise-card .description { 
    font-size: 1rem; 
    color: #333; 
    line-height: 1.6; 
    margin-top: 15px; 
}

/* ========================
   SHOW (offres + entreprises)
======================== */
.offer-show, .entreprise-show {
    max-width: 900px;
    margin: 50px auto;
    padding: 0 20px;
}
.show-card {
    background-color: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    padding: 30px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.show-card h3 { 
    margin: 0; 
    color: var(--marron); 
    font-weight: 600; 
}
.description h4 { 
    font-size: 1.2rem; 
    color: var(--marron-clair); 
    margin-bottom: 10px; 
}
.description p { 
    font-size: 1rem; 
    line-height: 1.6; 
    color: #333; 
}

/* Boutons */

.view-btn {
    margin-top: auto;
    align-self: flex-start;
    padding: 10px 20px;
    background-color: var(--saumon-clair);
    color: var(--marron);
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s;
}

/* --- Bouton principal (marron) --- */
.view-btn:hover {
    background-color: var(--saumon); 
    color: white; 
}


.btn-back {
    align-self: flex-start;
    padding: 10px 20px;
    background-color: var(--saumon-clair);
    color: var(--marron);
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s;
}
.btn-back:hover { 
    background-color: var(--saumon); 
    color: white; 
}

/* Badges contrats */
.badge { 
    padding: 5px 12px; 
    border-radius: 8px; 
    font-size: 0.9rem; 
    display: inline-block; 
    margin-bottom: 15px;
    text-align: right;
}
.badge.cdi { background-color: var(--saumon); color: white; }
.badge.cdd { background-color: var(--marron-clair); color: white; }
.badge.indépendant { background-color: var(--marron); color: white; }

/* ========================
   FORMULAIRES CREATE/EDIT
======================== */
.edit-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    max-width: 700px;
    margin: 30px auto;
}
.edit-form label {
    font-weight: 600;
    margin-bottom: 5px;
    color: var(--marron);
}
.edit-form input[type="text"],
.edit-form input[type="date"],
.edit-form select,
.edit-form textarea {
    padding: 12px 15px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 1rem;
    width: 100%;
    font-family: 'Bungee', sans-serif;
}
.edit-form textarea { resize: vertical; }
.edit-form button.view-btn {
    align-self: flex-start;
    padding: 10px 20px;
    font-weight: 600;
    border-radius: 10px;
    border: none;
    background-color: var(--marron);
    color: #fff;
    cursor: pointer;
    transition: background 0.3s;
}
.edit-form button.view-btn:hover {
    background-color: var(--marron-clair);
}

/* ========================
   BOUTON NOUVELLE OFFRE
======================== */
.new-offer-container {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}
.new-offer-btn {
    background-color: var(--marron);
    color: white;
    padding: 10px 18px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.2s ease;
}
.new-offer-btn:hover {
    background-color: var(--marron-clair);
}

/* ========================
   FLASH MESSAGES
======================== */
.flash-message {
    padding: 12px 20px;
    margin: 10px auto;
    border-radius: 6px;
    width: 80%;
    max-width: 600px;
    text-align: center;
    font-weight: bold;
    animation: fadeOut 4s forwards;
}
.flash-message.success { background-color: #4CAF50; color: white; }
.flash-message.warning { background-color: #ff9800; color: white; }
.flash-message.error   { background-color: #f44336; color: white; }

@keyframes fadeOut {
    0% { opacity: 1; }
    80% { opacity: 1; }
    100% { opacity: 0; display: none; }
}

.candidats-section {
    margin-top: 25px;
    background: var(--saumon-clair);
    border-radius: 12px;
    padding: 15px 20px;
}

.candidats-section h4 {
    color: var(--marron);
    margin-bottom: 10px;
}

.candidats-section ul {
    list-style: none;
    padding-left: 0;
}

.candidats-section li {
    background: #fff;
    margin-bottom: 8px;
    padding: 8px 12px;
    border-radius: 8px;
}


/* customizable snowflake styling */
.snowflake {
  color: var(--saumon);
  font-size: 20px;
  font-family: Arial;
  text-shadow: 0 0 1px #000;
}

@-webkit-keyframes snowflakes-fall{0%{top:20%}100%{top:100%}}@-webkit-keyframes snowflakes-shake{0%{-webkit-transform:translateX(0px);transform:translateX(0px)}50%{-webkit-transform:translateX(80px);transform:translateX(80px)}100%{-webkit-transform:translateX(0px);transform:translateX(0px)}}@keyframes snowflakes-fall{0%{top:-10%}100%{top:100%}}@keyframes snowflakes-shake{0%{transform:translateX(0px)}50%{transform:translateX(80px)}100%{transform:translateX(0px)}}.snowflake{position:fixed;top:-10%;z-index:9999;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;cursor:default;-webkit-animation-name:snowflakes-fall,snowflakes-shake;-webkit-animation-duration:10s,3s;-webkit-animation-timing-function:linear,ease-in-out;-webkit-animation-iteration-count:infinite,infinite;-webkit-animation-play-state:running,running;animation-name:snowflakes-fall,snowflakes-shake;animation-duration:10s,3s;animation-timing-function:linear,ease-in-out;animation-iteration-count:infinite,infinite;animation-play-state:running,running}.snowflake:nth-of-type(0){left:1%;-webkit-animation-delay:0s,0s;animation-delay:0s,0s}.snowflake:nth-of-type(1){left:10%;-webkit-animation-delay:1s,1s;animation-delay:1s,1s}.snowflake:nth-of-type(2){left:20%;-webkit-animation-delay:6s,.5s;animation-delay:6s,.5s}.snowflake:nth-of-type(3){left:30%;-webkit-animation-delay:4s,2s;animation-delay:4s,2s}.snowflake:nth-of-type(4){left:40%;-webkit-animation-delay:2s,2s;animation-delay:2s,2s}.snowflake:nth-of-type(5){left:50%;-webkit-animation-delay:8s,3s;animation-delay:8s,3s}.snowflake:nth-of-type(6){left:60%;-webkit-animation-delay:6s,2s;animation-delay:6s,2s}.snowflake:nth-of-type(7){left:70%;-webkit-animation-delay:2.5s,1s;animation-delay:2.5s,1s}.snowflake:nth-of-type(8){left:80%;-webkit-animation-delay:1s,0s;animation-delay:1s,0s}.snowflake:nth-of-type(9){left:90%;-webkit-animation-delay:3s,1.5s;animation-delay:3s,1.5s}

</style>

    @yield('css')
</head>
<body>
    <div class="snowflakes" aria-hidden="true"> <div class="snowflake"> ❅ </div> <div class="snowflake"> ❅ </div> <div class="snowflake"> ❆ </div> <div class="snowflake"> ❄ </div> <div class="snowflake"> ❅ </div> <div class="snowflake"> ❆ </div> <div class="snowflake"> ❄ </div> <div class="snowflake"> ❅ </div> <div class="snowflake"> ❆ </div> <div class="snowflake"> ❄ </div> </div>
    <!-- Header -->
<header>
    <a href="/" class="logo">
        <img src="{{ asset('jobpilot-logo.png') }}" alt="JobPilot Logo">
    </a>
    <nav>
        <ul>
            <li><a href="/offres">OFFRES D'EMPLOI</a></li>
            <li><a href="/entreprises">ENTREPRISES</a></li>
            <li><a href="/candidats">CANDIDATS</a></li>

            @auth
                <li>
                    {{ Auth::user()->name }}
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="new-offer-btn" type="submit">
                            Déconnexion
                        </button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}">Connexion</a></li>
                <li><a href="{{ route('register') }}">Inscription</a></li>
            @endauth
        </ul>
    </nav>
</header>


    <!-- Contenu -->
    @yield('content')

    <!-- Footer -->
    <footer>
        &copy; {{ date('Y') }} JobPilot. Tous droits réservés.
    </footer>
</body>
</html>
