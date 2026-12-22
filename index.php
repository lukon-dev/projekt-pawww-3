<!doctype html>
<html lang="pl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="icon" href="img/favicon.png" />
    <meta name="description" content="Projekt 1" />
    <meta name="keywords" content="HTML5, CSS3, JavaScript" />
    <meta name="author" content="Łukasz Klus" />
    <title>Słońce w słoiku – kuchnia śródziemnomorska</title>
  </head>
  <body>
    <header>
      <nav>
        <p id="logo">
          <a href="?strona=glowna"
            ><img
              src="img/logo.jpg"
              alt="Logo Słońce w słoiku, słoik z zachodzącym słońcem"
            />Słońce w słoiku</a
          >
        </p>

        <ul>
          <li><a href="?strona=glowna">Strona główna</a></li>
          <li><a href="podstrony/przepisy.html">Przepisy</a></li>
          <li><a href="podstrony/kraje.html">Kraje</a></li>
          <li><a href="podstrony/galeria.html">Galeria</a></li>
          <li><a href="podstrony/porady.html">Porady kulinarne</a></li>
          <li><a href="podstrony/kontakt.html">Kontakt</a></li>
        </ul>
      </nav>
    </header>
    <main>
      <?php
      $podstrony = [
        'glowna' => 'podstrony/glowna.php'
      ];
      $strona = $_GET['strona'] ?? 'glowna';
      $plik = $podstrony[$strona] ?? null;

      if ($plik && file_exists($plik)) include($plik);
      else echo '<p>Brak plik</p>';
      ?>
    </main>
    <footer>
      <p>&copy; 2026 Słońce w słoiku. Wszystkie prawa zastrzeżone</p>
      <p>Autor: Łukasz Klus</p>
    </footer>
    <script src="javascript/buttons.js" defer></script>
    <script src="javascript/czasData.js" defer></script>
  </body>
</html>
