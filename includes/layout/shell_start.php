<?php
/**
 * App shell: forest sidebar + white header. Opens <main class="content">.
 *   $activeNav   string    dashboard, plants, add_plant, sensors, manage_sensors, add_location, tanks, settings, notifications
 *   $pageContext string    page name shown as the last breadcrumb
 *   $breadcrumb  array     optional [label => href] crumbs before the current page
 */
$activeNav   = $activeNav ?? '';
$pageContext = $pageContext ?? ($pageTitle ?? '');
$breadcrumb  = $breadcrumb ?? [];
$shellUser   = $_SESSION['username'] ?? '';
/* Other apps on this localhost share the PHP session cookie and can overwrite
   $_SESSION['username'] (e.g. SONARA). Show this app's own account name, read-only by userID. */
if (!function_exists('sf_shell_db')) {
    /* Page without a connection (failsafe.php): open one in function scope so db.php's variables stay local. */
    function sf_shell_db() {
        require __DIR__ . '/../../db.php';
        return isset($conn) && $conn instanceof mysqli ? $conn : null;
    }
}
$sfDb = (isset($conn) && $conn instanceof mysqli) ? $conn : (!empty($_SESSION['userID']) ? sf_shell_db() : null);
if ($sfDb && !empty($_SESSION['userID'])) {
    $sfUserStmt = $sfDb->prepare('SELECT username FROM users WHERE userID = ?');
    if ($sfUserStmt) {
        $sfUserStmt->bind_param('i', $_SESSION['userID']);
        $sfUserStmt->execute();
        $sfUserStmt->bind_result($sfUserName);
        if ($sfUserStmt->fetch() && $sfUserName !== null) { $shellUser = $sfUserName; }
        $sfUserStmt->close();
    }
}
// Tanks live on the dashboard, so tank pages highlight Dashboard in the sidebar.
if ($activeNav === 'tanks') { $activeNav = 'dashboard'; }
// Adding a plant is a modal on My plants; the standalone page highlights My plants.
if ($activeNav === 'add_plant') { $activeNav = 'plants'; }

$navGroups = [
    'Overview' => [
        'dashboard' => ['dashboard.php', 'fa-house', 'Dashboard'],
    ],
    'Crops' => [
        'plants'         => ['plants.php', 'fa-seedling', 'My plants'],
    ],
    'Sensors' => [
        'sensors'        => ['sensors.php', 'fa-chart-line', 'Sensor readings'],
        'manage_sensors' => ['manage_sensors.php', 'fa-microchip', 'Manage sensors'],
        'add_location'   => ['add_sensor_location.php', 'fa-location-dot', 'Farm locations'],
    ],
    'System' => [
        'settings'      => ['failsafe.php', 'fa-shield-halved', 'Failsafe & timers'],
        'notifications' => ['notifications.php', 'fa-bell', 'Notifications'],
    ],
];

if (!function_exists('sf_current')) {
    function sf_current($key, $active) {
        return $key === $active ? ' aria-current="page"' : '';
    }
}
?>
<a class="sr-only" href="#main">Skip to content</a>
<div class="app" id="app">
    <aside class="sidebar" id="sidebar" aria-label="Main navigation">
        <a href="dashboard.php" class="brand" aria-label="Smart Farming home">
            <span class="brand-mark"><i class="fas fa-seedling" aria-hidden="true"></i></span>
            <span class="brand-name wordmark" translate="no"><b>Smart</b> <em>Farming</em></span>
        </a>

        <nav class="side-nav">
            <?php foreach ($navGroups as $groupName => $items): ?>
                <div class="nav-group">
                    <div class="nav-group-title"><?= htmlspecialchars($groupName) ?></div>
                    <?php foreach ($items as $key => [$href, $icon, $label]): ?>
                        <a href="<?= $href ?>" class="nav-item" data-tip="<?= $label ?>"<?= sf_current($key, $activeNav) ?>>
                            <i class="fas <?= $icon ?>" aria-hidden="true"></i><span><?= $label ?></span>
                            <?php if ($key === 'notifications'): ?><em class="nav-badge" id="navNotifBadge"></em><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </nav>

        <!-- Collapse / expand handle, centred on the sidebar edge -->
        <button type="button" class="collapse-btn" id="collapseBtn" data-tip="Expand menu" aria-label="Collapse menu" aria-pressed="false">
            <i class="fas fa-angles-left" aria-hidden="true"></i><span>Collapse</span>
        </button>
        <div class="side-foot">
            <?php include __DIR__ . '/../test_page_button.php'; ?>
            <?php if ($shellUser !== ''): ?>
            <div class="side-user">
                <span class="avatar" aria-hidden="true"><?= htmlspecialchars(mb_substr($shellUser, 0, 1)) ?></span>
                <span class="side-user-name"><?= htmlspecialchars($shellUser) ?></span>
                <a href="logout.php" class="nav-logout" data-tip="Log out" aria-label="Log out"><i class="fas fa-right-from-bracket" aria-hidden="true"></i></a>
            </div>
            <?php endif; ?>
        </div>
    </aside>

    <div class="scrim" data-nav-close></div>

    <div class="main">
        <header class="topbar">
            <button type="button" class="icon-btn menu-btn" id="menuBtn" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
            <nav class="topbar-context" aria-label="Breadcrumb">
                <ol class="crumbs">
                    <?php foreach ($breadcrumb as $crumbLabel => $crumbHref): ?>
                        <li><a href="<?= htmlspecialchars($crumbHref) ?>"><?= htmlspecialchars($crumbLabel) ?></a></li>
                    <?php endforeach; ?>
                    <li><span aria-current="page"><?= htmlspecialchars($pageContext) ?></span></li>
                </ol>
            </nav>
            <div class="topbar-actions">
                <?php include __DIR__ . '/../notification.php'; ?>
                <?php if ($shellUser !== ''): ?>
                <div class="user-menu">
                    <button type="button" class="user-chip" id="userMenuBtn" aria-haspopup="true" aria-expanded="false" aria-controls="userMenu">
                        <span class="user-id">
                            <span class="user-name"><?= htmlspecialchars(ucfirst($shellUser)) ?></span>
                            <span class="user-handle">@<?= htmlspecialchars($shellUser) ?></span>
                        </span>
                        <span class="avatar" aria-hidden="true"><?= htmlspecialchars(mb_strtoupper(mb_substr($shellUser, 0, 1))) ?></span>
                        <i class="fas fa-chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="menu-pop" id="userMenu" hidden>
                        <div class="menu-head"><strong><?= htmlspecialchars(ucfirst($shellUser)) ?></strong><small>@<?= htmlspecialchars($shellUser) ?></small></div>
                        <a href="notifications.php"><i class="fas fa-bell" aria-hidden="true"></i>All notifications</a>
                        <a href="failsafe.php"><i class="fas fa-shield-halved" aria-hidden="true"></i>Failsafe &amp; timers</a>
                        <a href="logout.php" class="danger-link"><i class="fas fa-right-from-bracket" aria-hidden="true"></i>Log out</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </header>

        <main class="content" id="main">
