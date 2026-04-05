<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de contenu</title>
    <style>
        /* Style pour la publicité intrusive */
        .ad-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .ad-content {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 500px;
            position: relative;
            animation: fadeIn 0.5s;
        }
        
        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            cursor: pointer;
            font-size: 20px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
        
        /* Style pour le bouton de compte à rebours */
        .countdown-btn {
            background-color: #f44336;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }
        
        /* Style pour la bannière de cookies */
        .cookie-banner {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #333;
            color: white;
            padding: 15px;
            text-align: center;
            z-index: 10000;
            display: none;
        }
        
        .cookie-banner button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 8px 15px;
            margin: 0 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        /* Style pour la publicité intégrée */
        .main-content {
            position: relative;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .inline-ad {
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
            position: relative;
        }
        
        .inline-ad h3 {
            color: #e74c3c;
            margin-top: 0;
        }
        
        .inline-ad img {
            max-width: 100%;
            height: auto;
            margin: 10px 0;
        }
        
        .ad-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #e74c3c;
            color: white;
            padding: 2px 5px;
            font-size: 10px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <!-- Contenu principal de la page avec publicité intégrée -->
    <div class="main-content">
        <h1>Contenu intéressant</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam auctor, nisl eget ultricies tincidunt, nisl nisl aliquam nisl, eget ultricies nisl nisl eget nisl.</p>
        
        <!-- Publicité intégrée -->
        <div class="inline-ad" id="inlineAd">
            <span class="ad-badge">Publicité</span>
            <h3>Découvrez notre offre exceptionnelle !</h3>
            <img src="https://via.placeholder.com/600x200" alt="Publicité">
            <p>Profitez de -30% sur tous nos produits cette semaine seulement</p>
            <button onclick="window.location.href='#'">Voir l'offre</button>
        </div>
        
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam auctor, nisl eget ultricies tincidunt, nisl nisl aliquam nisl, eget ultricies nisl nisl eget nisl.</p>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam auctor, nisl eget ultricies tincidunt, nisl nisl aliquam nisl, eget ultricies nisl nisl eget nisl.</p>
    </div>
    
    <!-- Publicité intrusive -->
    <div class="ad-overlay" id="adOverlay">
        <div class="ad-content">
            <span class="close-btn" id="closeBtn">&times;</span>
            <h2>Offre spéciale!</h2>
            <p>Profitez de notre promotion exclusive aujourd'hui seulement!</p>
            <img src="images/logo.png" alt="Promotion" style="width:100%; margin:10px 0;">
            <button class="countdown-btn" id="countdownBtn">Fermer (5)</button>
        </div>
    </div>
    
    <!-- Bannière de consentement aux cookies -->
    <div class="cookie-banner" id="cookieBanner">
        <p>Ce site utilise des cookies pour améliorer votre expérience. En continuant, vous acceptez notre utilisation des cookies.</p>
        <button id="acceptCookies">Accepter</button>
        <button id="rejectCookies">Refuser</button>
    </div>

    <script>
        // Gestion des cookies
        function setCookie(name, value, days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            const expires = "expires=" + date.toUTCString();
            document.cookie = name + "=" + value + ";" + expires + ";path=/";
        }
        
        function getCookie(name) {
            const cookieName = name + "=";
            const decodedCookie = decodeURIComponent(document.cookie);
            const cookieArray = decodedCookie.split(';');
            for(let i = 0; i < cookieArray.length; i++) {
                let cookie = cookieArray[i];
                while (cookie.charAt(0) === ' ') {
                    cookie = cookie.substring(1);
                }
                if (cookie.indexOf(cookieName) === 0) {
                    return cookie.substring(cookieName.length, cookie.length);
                }
            }
            return "";
        }
        
        // Vérifier le consentement aux cookies
        if (getCookie("cookieConsent") === "") {
            document.getElementById('cookieBanner').style.display = 'block';
        }
        
        // Gestion des boutons de consentement
        document.getElementById('acceptCookies').addEventListener('click', function() {
            setCookie("cookieConsent", "accepted", 30);
            document.getElementById('cookieBanner').style.display = 'none';
            // Afficher les publicités si elles étaient cachées
            document.getElementById('inlineAd').style.display = 'block';
        });
        
        document.getElementById('rejectCookies').addEventListener('click', function() {
            setCookie("cookieConsent", "rejected", 30);
            document.getElementById('cookieBanner').style.display = 'none';
            // Cacher les publicités
            document.getElementById('inlineAd').style.display = 'none';
        });
        
        // Masquer la pub intégrée si l'utilisateur a refusé les cookies
        if (getCookie("cookieConsent") === "rejected") {
            document.getElementById('inlineAd').style.display = 'none';
        }
        
        // Afficher la publicité seulement si l'utilisateur n'a pas déjà fermé et a accepté les cookies
        if (getCookie("adClosed") !== "true" && getCookie("cookieConsent") === "accepted") {
            setTimeout(function() {
                document.getElementById('adOverlay').style.display = 'flex';
                startCountdown();
            }, 5000); // 5 secondes après le chargement
        }
            
        // Fermer la pub quand on clique sur la croix
        document.getElementById('closeBtn').addEventListener('click', function() {
            document.getElementById('adOverlay').style.display = 'none';
            setCookie("adClosed", "true", 1); // Cookie expire dans 1 jour
        });
        
        // Compte à rebours avant de pouvoir fermer
        function startCountdown() {
            let seconds = 5;
            const btn = document.getElementById('countdownBtn');
            
            const timer = setInterval(function() {
                seconds--;
                btn.textContent = `Fermer (${seconds})`;
                
                if (seconds <= 0) {
                    clearInterval(timer);
                    btn.textContent = 'Fermer';
                    btn.addEventListener('click', function() {
                        document.getElementById('adOverlay').style.display = 'none';
                        setCookie("adClosed", "true", 1); // Cookie expire dans 1 jour
                    });
                }
            }, 1000);
        }
    </script>
</body>
</html>