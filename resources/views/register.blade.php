<html>
  <head>
  <script>
      const BASE_URL = "{{ url('/') }}";
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset = "utf-8">
    <title>NITTO</title>
    <link rel="stylesheet" href="{{ url('css/registrazione.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Elsie+Swash+Caps:wght@900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <script src = "{{ url('js/registrazione.js') }}" defer></script>
  </head>

  <body>
    <section id = "login">
      <div class = "rrr">  
        <h2>Registrati</h2>
        <p class = "registrazione">Hai già un account? <a href="{{ url('login') }}">Accedi</a></p>
        <img src = "css/immagini/logo-header-3.png" id = "logo">
        <div id = "blocco">          
          <form action="" name="iscriviti" method="POST" enctype="multipart/form-data">
            @csrf
            <label>Carica l'immagine profilo<input type="file" id="img" name="immagine" accept="image/*"></label>

            <div class = "riga">
              <div class="name">
                <label for='name'>Nome</label>
                <input type='text' name='name' value='{{ old("name") }}'>
              </div>

              <div class="surname">
                <label for='surname'>Cognome</label>
                <input type='text' name='surname' value='{{ old("surname") }}'>
              </div>
            </div>  
             
            <div class="riga">
              <div class="username">
                <label for='username'>Nome utente</label>
                <input type='text' name='username' value='{{ old("username") }}'>
                <div><span></span></div>
              </div>
                
              <div class="email">
                <label for='email'>Email</label>
                <input type='text' name='email' value='{{ old("email") }}'>
                <div><span></span></div>
              </div>
            </div>
            
            <div class="riga">
              <div class="password">
                <label for='password'>Password</label>
                <input type='password' name='password' value='{{ old("password") }}'>
                <div><span></span></div>              
              </div>
                
              <div class="confirm_password">
                <label for='confirm_password'>Conferma Password</label>
                <input type='password' name='confirm_password' value='{{ old("confirm_password") }}'>
                <div><span></span></div>
              </div>
            </div>

            @if($error == 'formato')
              <section class='error'>Formato non corretto. Sono consentiti solo jpeg, png, jpg.</section>
            @elseif($error == 'dimensioni')
              <section class='error'>Il file non deve superare 2MB.</section>
            @elseif($error == 'password')
              <section class='error'>Le password non coincidono.</section>
            @endif

            <p>
              <label>&nbsp;<input type="submit" name="iscrizione" id="iscrizione" value="Iscriviti"></label>
            </p>
          </form>
        </div>
      </div>
    </section>    
  </body>
</html>
