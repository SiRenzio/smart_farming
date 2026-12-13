<?php
/**
 * Document head. Set before including:
 *   $pageTitle  string   tab title (without the app name)
 *   $pageCss    string[] page stylesheets in assets/css
 *   $pageHead   string   optional extra raw tags (e.g. Leaflet CSS, Chart.js)
 *   $bodyClass  string   optional body class
 */
$pageTitle = $pageTitle ?? 'Smart Farming';
$pageCss   = $pageCss ?? [];
$pageHead  = $pageHead ?? '';
$bodyClass = $bodyClass ?? '';
if (!function_exists('sf_asset')) {
    /* Cache-busting URL for files in assets/: appends the file's modified time. */
    function sf_asset($path) {
        $file = __DIR__ . '/../../assets/' . $path;
        return '../assets/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#005840">
    <title><?= htmlspecialchars($pageTitle) ?> · Smart Farming</title>
    <script>try{if(localStorage.getItem('sf.sidebar')==='collapsed')document.documentElement.classList.add('sb-collapsed')}catch(e){}</script>
    <link rel="preload" href="../assets/fonts/poppins-latin-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="../assets/fonts/poppins-latin-600.woff2" as="font" type="font/woff2" crossorigin>
    <link href="<?= sf_asset('css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= sf_asset('css/theme.css') ?>" rel="stylesheet">
    <link href="<?= sf_asset('css/app.css') ?>" rel="stylesheet">
    <link href="<?= sf_asset('css/notifications.css') ?>" rel="stylesheet">
    <?php foreach ($pageCss as $css): ?>
    <link href="<?= sf_asset('css/' . $css) ?>" rel="stylesheet">
    <?php endforeach; ?>
    <script src="<?= sf_asset('js/ui.js') ?>"></script>
    <?= $pageHead ?>
</head>
<body class="<?= htmlspecialchars($bodyClass) ?>">
