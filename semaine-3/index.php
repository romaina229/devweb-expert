<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
$hostname = gethostname();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>TP Docker PHP</title>
</head>
<body>
  <h1>Bienvenue sur mon application PHP – Version améliorée</h1>
  <p>Cette application est exécutée dans un conteneur Docker. Et son environnement est configuré pour fonctionner de manière optimale. Sa page info est disponible <a href="info.php">ici</a>.</p>
  <p><a href="info.php">Voir les informations sur l'application</a></p>
  <p>Version applicative :
    <strong><?= htmlspecialchars($version) ?></strong>
  </p>
  <p>Conteneur :
    <code><?= htmlspecialchars($hostname) ?></code>
  </p>
  <p>Date du serveur : <?= date("Y-m-d H:i:s") ?></p>
  <p>Version PHP : <?= phpversion() ?></p>
</body>
</html>