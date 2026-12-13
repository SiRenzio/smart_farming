<?php
require_once '../db.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate
    if (!$username || !$email || !$password || !$confirm_password) {
        $errors[] = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    } elseif ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    // Check for existing username/email
    if (!$errors) {
        $stmt = $conn->prepare('SELECT userID FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Username or email already exists.';
        }
        $stmt->close();
    }

    // Register user
    if (!$errors) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $username, $email, $password_hash);
        if ($stmt->execute()) {
            $success = 'Registration successful! <a href="login.php">Login here</a>.';
        } else {
            $errors[] = 'Registration failed. Please try again.';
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
    <title>Create account · Smart Farming</title>
    <link href="../assets/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/theme.css?v=<?= @filemtime(__DIR__ . '/../assets/css/theme.css') ?>" rel="stylesheet">
    <link href="../assets/css/app.css?v=<?= @filemtime(__DIR__ . '/../assets/css/app.css') ?>" rel="stylesheet">
    <link href="../assets/css/auth.css?v=<?= @filemtime(__DIR__ . '/../assets/css/auth.css') ?>" rel="stylesheet">
    <script src="../assets/js/ui.js?v=<?= @filemtime(__DIR__ . '/../assets/js/ui.js') ?>"></script>
</head>
<body>
    <div class="auth register-container">
        <?php include '../includes/layout/auth_panel.php'; ?>

        <main class="auth-main">
            <div class="auth-card register-card">
                <a href="../index.php" class="mobile-brand">
                    <span class="brand-mark"><i class="fas fa-seedling"></i></span> <span class="wordmark"><b>Smart</b> <em>Farming</em></span>
                </a>

                <div class="register-header">
                    <h1>Create your <em>account.</em></h1>
                    <p class="lead">You will use it to manage your crops, field sensors and fertigation tanks.</p>
                </div>

                <?php if ($errors): ?>
                    <div class="error-message" role="alert">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div><?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="success-message" role="status">
                        <i class="fas fa-check-circle"></i> <div><?php echo $success; ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" action="register.php">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text"
                                   id="username"
                                   name="username"
                                   class="form-input"
                                   placeholder="Choose a username"
                                   autocomplete="username" spellcheck="false" autocapitalize="none"
                                   required
                                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-input"
                                   placeholder="you@example.com"
                                   autocomplete="email" spellcheck="false"
                                   required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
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
                                   placeholder="Create a password"
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="pw-toggle" aria-controls="password" aria-pressed="false" aria-label="Show password" title="Show password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm password</label>
                        <div class="input-icon has-toggle">
                            <i class="fas fa-lock"></i>
                            <input type="password"
                                   id="confirm_password"
                                   name="confirm_password"
                                   class="form-input"
                                   placeholder="Type the password again"
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="pw-toggle" aria-controls="confirm_password" aria-pressed="false" aria-label="Show password" title="Show password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="register-btn">
                        <i class="fas fa-user-plus"></i> Create account
                    </button>
                </form>

                <div class="auth-switch login-link">
                    Already have an account? <a href="login.php">Sign in</a>
                </div>
            </div>
            <p class="auth-foot"><i class="fas fa-tower-broadcast" aria-hidden="true"></i> Field node and tank controller report to this dashboard.</p>
        </main>
    </div>
</body>
</html>
