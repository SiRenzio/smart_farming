<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#005840">
    <link rel="preload" href="assets/fonts/poppins-latin-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="assets/fonts/poppins-latin-700.woff2" as="font" type="font/woff2" crossorigin>
    <title>Smart Farming</title>
    <link href="assets/css/all.min.css" rel="stylesheet">
    <link href="assets/css/theme.css?v=<?= @filemtime(__DIR__ . '/assets/css/theme.css') ?>" rel="stylesheet">
    <link href="assets/css/app.css?v=<?= @filemtime(__DIR__ . '/assets/css/app.css') ?>" rel="stylesheet">
    <script src="assets/js/ui.js"></script>
    <link href="assets/css/auth.css?v=<?= @filemtime(__DIR__ . '/assets/css/auth.css') ?>" rel="stylesheet">
</head>
<body>
    <div class="auth welcome-container">
        <?php $authBase = 'pages/'; include 'includes/layout/auth_panel.php'; ?>

        <main class="auth-main">
            <div class="auth-card">
                <h1 class="welcome-title"><span class="brand-mark welcome-mark"><i class="fas fa-seedling"></i></span> <span class="wordmark"><b>Smart</b> <em>Farming</em></span></h1>
                <p class="lead welcome-subtitle">Watch your soil, feed your plants the right mix, and let the tanks water on schedule.</p>

                <div class="welcome-actions action-links">
                    <a href="pages/login.php" class="btn btn-primary">
                        <i class="fas fa-right-to-bracket"></i> Sign in
                    </a>
                    <a href="pages/register.php" class="btn">
                        <i class="fas fa-user-plus"></i> Create an account
                    </a>
                </div>

                <ul class="welcome-features">
                    <li>
                        <span class="feature-icon"><i class="fas fa-microchip"></i></span>
                        <div><strong>Soil sensors</strong><span>Live N-P-K, pH, moisture and temperature from the field.</span></div>
                    </li>
                    <li>
                        <span class="feature-icon"><i class="fas fa-leaf"></i></span>
                        <div><strong>Plant nutrition</strong><span>Set what each crop needs at every growth stage.</span></div>
                    </li>
                    <li>
                        <span class="feature-icon"><i class="fas fa-water"></i></span>
                        <div><strong>Automatic tanks</strong><span>Mixing and watering run on their own, with safety timers.</span></div>
                    </li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>
