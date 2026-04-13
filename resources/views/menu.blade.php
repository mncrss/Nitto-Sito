<html>
  <head>
    <script>
      const BASE_URL = "{{ url('/') }}";
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset = "utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NITTO</title>
    <link rel="stylesheet" href="{{ url('css/menu.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Elsie+Swash+Caps:wght@900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <script src = "{{ url('js/menu.js') }}" defer></script>
  </head>

  <body>
    <nav id = "navigazione">
      <img src="css/immagini/logo-header-1.png"/>
      <div class ="info">
        <a href = "{{ url('homepage') }}">Home</a>
        <a href = "{{ url('chisiamo') }}">Chi Siamo</a>
        <a href = "{{ url('menu') }}">Menù</a>
        <a href = "{{ url('prenota') }}">Prenota</a>
        <a href = "{{ url('profile') }}">Profilo</a>
        <a href = "https://www.facebook.com/Oasifruttidimare/"><img src="css/immagini/facebook_logo_icon_181322.png"></a>          
        <a href = "https://www.instagram.com/oasi_frutti_di_mare_da_nitto/"><img src="css/immagini/Instagram-PNGinstagram-icon-png.png"></a>
      </div>
        
      <div id = "tenda">
        <div id="strisce">
          <div></div>            
          <div></div>
          <div></div>
        </div>
        <div id="tendina" class = "hidden">
          <a href = "{{ url('homepage') }}">Home</a>
          <a href = "{{ url('chisiamo') }}">Chi Siamo</a>
          <a href = "{{ url('menu') }}">Menù</a>
          <a href = "{{ url('prenota') }}">Prenota</a>
          <a href = "{{ url('profile') }}">Profilo</a>
          <a href = "https://www.facebook.com/Oasifruttidimare/">Facebook</a>
          <a href = "https://www.instagram.com/oasi_frutti_di_mare_da_nitto/">Instagram</a>
        </div>
      </div>
    </nav>

    <section>
      <h1>Menù</h1>
      <p>N.B. Tutte le pietanze possono variare di giorno in giorno in base al pescato migliore</p>
      
      <form id="menuForm">
        <label for="tipologia">Tipologia di piatto:</label>
        <input type="text" id="tipologia" name="tipologia" placeholder = "cruditè, primo, secondo, contorno">
        <input type = "submit" id = "searchButton" value = "Cerca">
      </form>

      <div id="piatti"></div>
    </section>


    <section id="vini">
      <img src="css/immagini/5a3a2b1e06bec5.22103410151376156602768174.png">
      <div class="wine">
        <h2>Accompagna il tuo pasto a base di pesce<br>con un buon vino</h2>
        <p>Cerca il vino che preferisci per ottenere la sua descrizione<br>e decidere se fa al caso tuo</p>
        <form id="viniForm">
          <input type="text" id="searchQuery" placeholder="Inserisci il nome di vino">
          <input type = "submit" id="cerca" value="Cerca">
        </form>
      </div>
    </section>
    <div id="results"></div>

    <footer>
      <div id="end">
        <img src="css/immagini/logo-header-1.png" class="palma">
        <p class="finale">Piazza Mancini Battaglia n. 2/4/5/6 – 95126 Catania<br>
          Tel. 095 491165 / 095 493583<br>
          Cell. 347 303 0647 / 351 533 2632<br>
          Email: oasifruttidimaredanitto@gmail.com</p>
        <div id="social-media">
          <a href = "https://www.facebook.com/Oasifruttidimare/"><img src="css/immagini/facebook_logo_icon_181322.png" class="lg"></a>
          <a href = "https://www.instagram.com/oasi_frutti_di_mare_da_nitto/"><img src="css/immagini/Instagram-PNGinstagram-icon-png.png" class="lg"></a>
        </div>
      </div>
      <div class="cookies">
        <p>COOKIES  |  PRIVACY POLICY   |  SITEMAP</p>
      </div> 
      <div class = "copyright">
        <p>© 2023 OASI DA NITTO S.R.L.S P.IVA: 05791330870 | Sito web realizzato ed ottimizzato da PRISMI S.p.a.</p>
      </div>
    </footer>
    <a href="https://api.whatsapp.com/send/?phone=393886990555&text&type=phone_number&app_absent=0"><img src="css/immagini/whatsapp_logo_icon_147205.png" class = "whatsapp"></a>
  </body>
</html>