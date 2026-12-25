<?php
$appVersion = getenv('APP_VERSION') ?: '1.0.0';
$container = gethostname();
$serverDate = date('d/m/Y H:i:s');
$phpVersion = PHP_VERSION;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon application PHP conteneurisée</title>
</head>
<body>
    <h1>Mon application PHP conteneurisée — Version <?= htmlspecialchars($appVersion) ?></h1>
    <p><strong>Version applicative :</strong> <?= htmlspecialchars($appVersion) ?></p>
    <p><strong>Conteneur :</strong> <?= htmlspecialchars($container) ?></p>
    <p><strong>Date du serveur :</strong> <?= htmlspecialchars($serverDate) ?></p>
    <p><strong>Version PHP :</strong> <?= htmlspecialchars($phpVersion) ?></p>
</body>
</html>
