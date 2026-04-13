<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset = "utf-8">
    <title>NITTO</title>
    <link rel="stylesheet" href="{{ url('css/accesso.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Elsie+Swash+Caps:wght@900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
  </head>

  <body>
    <section id = "accesso">
      <div>  
        <h2>Accedi al tuo account</h2>
        <p class = "registrazione">Non hai un account? <a href="{{ url('register') }}">Iscriviti ora</a></p>
        <img src = "css/immagini/logo-header-2.png">
        <div id = "blocco">   
          <form action="" name="login" method="POST">
            @csrf
            <p>
              <label>Nome utente<input type="text" name="username" value='{{ old("username") }}'></label>
            </p>
            <p>
              <label>Password<input type="password" name="password" ></label>
            </p>
            <p>
              <label>&nbsp;<input type="submit" name="submit" id="submit" value="Accedi" action="index.php"></label>
            </p>  
            @if($error == 'credenziali')
              <section class='error'>Credenziali sbagliate</section>
            @elseif($error == 'vuoto')
              <section class='error'>Compilare tutti i campi.</section>
            @endif
          </form>
         </div>
      </div>
    </section>
  </body>
</html>