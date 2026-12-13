<?php
session_start();
require_once '../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_email = trim($_POST['username_email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username_email || !$password) {
        $error = 'All fields are required.';
    } else {
        $stmt = $conn->prepare('SELECT userID, username, password_hash FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username_email, $username_email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($userID, $username, $password_hash);
            $stmt->fetch();
            if (password_verify($password, $password_hash)) {
                // Success: set session and redirect
                $_SESSION['userID'] = $userID;
                $_SESSION['username'] = $username;
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid credentials.';
            }
        } else {
            $error = 'Invalid credentials.';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#005840">
    <link rel="preload" href="../assets/fonts/poppins-latin-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="../assets/fonts/poppins-latin-700.woff2" as="font" type="font/woff2" crossorigin>
    <title>Sign in · Smart Farming</title>
    <link href="../assets/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/theme.css?v=<?= @filemtime(__DIR__ . '/../assets/css/theme.css') ?>" rel="stylesheet">
    <link href="../assets/css/app.css?v=<?= @filemtime(__DIR__ . '/../assets/css/app.css') ?>" rel="stylesheet">
    <link href="../assets/css/auth.css?v=<?= @filemtime(__DIR__ . '/../assets/css/auth.css') ?>" rel="stylesheet">
    <script src="../assets/js/ui.js?v=<?= @filemtime(__DIR__ . '/../assets/js/ui.js') ?>"></script>
</head>
<body>
    <div class="auth login-container">
        <?php include '../includes/layout/auth_panel.php'; ?>

        <main class="auth-main">
            <div class="auth-card login-card">
                <a href="../index.php" class="mobile-brand">
                    <span class="brand-mark"><i class="fas fa-seedling"></i></span> <span class="wordmark"><b>Smart</b> <em>Farming</em></span>
                </a>

                <div class="login-header">
                    <h1>Welcome <em>back.</em></h1>
                    <p class="lead">Sign in to check your field readings, tanks and valves.</p>
                </div>

                <?php if ($error): ?>
                    <div class="error-message" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="login.php">
                    <div class="form-group">
                        <label for="username_email">Username or email</label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text"
                                   id="username_email"
                                   name="username_email"
                                   class="form-input"
                                   placeholder="Your username or email"
                                   autocomplete="username" spellcheck="false" autocapitalize="none"
                                   required
                                   value="<?php echo htmlspecialchars($_POST['username_email'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-icon has-toggle">
                            <i class="fas fa-lock"></i>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-input"
                                   placeholder="Your password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="pw-toggle" aria-controls="password" aria-pressed="false" aria-label="Show password" title="Show password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        <i class="fas fa-right-to-bracket"></i> Sign in
                    </button>
                </form>

                <div class="auth-switch register-link">
                    New here? <a href="register.php">Create an account</a>
                </div>
            </div>
            <p class="auth-foot"><i class="fas fa-tower-broadcast" aria-hidden="true"></i> Field node and tank controller report to this dashboard.</p>
        </main>
    </div>
</body>
</html>
