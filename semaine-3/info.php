<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Informations sur l'application</title>
</head>
<body>
    <h1>Informations sur l'application</h1>

    <p>Nom : TP Docker PHP</p>
    <p>Technologie : PHP / Apache</p>
    <p>Version : <?= htmlspecialchars($version) ?></p>
    <p>Environnement : Conteneur Docker</p>

    <a href="/">Retour à l'accueil</a>
</body>
</html>