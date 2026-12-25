<?php
$appVersion = getenv('APP_VERSION') ?: 'non définie';
$container = gethostname();
$phpVersion = PHP_VERSION;
$serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'Inconnu';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations techniques</title>
</head>
<body>
    <h1>Informations sur l'application</h1>

    <p><strong>Version applicative :</strong> <?= htmlspecialchars($appVersion) ?></p>
    <p><strong>Nom du conteneur :</strong> <?= htmlspecialchars($container) ?></p>
    <p><strong>Version PHP :</strong> <?= htmlspecialchars($phpVersion) ?></p>
    <p><strong>Serveur web :</strong> <?= htmlspecialchars($serverSoftware) ?></p>
</body>
</html>