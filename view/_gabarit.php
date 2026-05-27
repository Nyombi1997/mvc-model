<?php
    $pageTitle = htmlspecialchars($title_page ?? 'Your Request', ENT_QUOTES, 'UTF-8');
    $assetVersion = static function ($path) {
        $fullPath = ROOT . ltrim($path, '/');
        return file_exists($fullPath) ? filemtime($fullPath) : time();
    };
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <meta name="description" content="Base propre pour relancer le projet Your Request.">
    <link rel="stylesheet" href="<?= ASSET ?>css/style.css?v=<?= $assetVersion('asset/css/style.css') ?>">
    <link rel="stylesheet" href="<?= ASSET ?>css/responsive.css?v=<?= $assetVersion('asset/css/responsive.css') ?>">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="<?= BASE_URL ?>accueil" aria-label="Retour à l'accueil">
            <span class="brand-mark">YR</span>
            <span>Your Request</span>
        </a>
        <nav class="main-nav" aria-label="Navigation principale">
            <a href="<?= BASE_URL ?>accueil">Accueil</a>
        </nav>
    </header>

    <main>
        <?= $contentPage ?>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> Your Request. Base de projet prête à évoluer.</p>
    </footer>
</body>
</html>
