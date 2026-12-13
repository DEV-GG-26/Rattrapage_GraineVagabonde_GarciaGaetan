<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/css/style.css">
    <title>La Graine Vagabonde</title>
</head>
<body>
    <header>
        <h1>La Graine Vagabonde</h1>
        <p>Grainothèque de la médiathèque des Izards</p>
        <nav>
            <?php if (isset($_SESSION['pseudo'])) { ?>
                <h2>Bonjour <?php echo htmlspecialchars($_SESSION['pseudo']) ?></h2>
                <a href="index.php">Accueil</a>
                <a href="deconnexion.php">Se déconnecter</a>
            <?php } else { ?>
                <a href="index.php">Accueil</a>
                <a href="inscription.php">Inscription</a>
                <a href="connexion.php">Connexion</a>
            <?php } ?>
        </nav>
    </header>
    <main>