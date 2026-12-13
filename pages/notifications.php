<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

// No queries here: the list is read client-side from the existing api/fetch_notifications.php.
$pageTitle   = 'Notifications';
$pageCss     = ['notifications_page.css'];
$activeNav   = 'notifications';
$pageContext = 'Notifications';
$breadcrumb  = ['System' => 'failsafe.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="page-head">
            <div>
                <h1>Notifications</h1>
                <p>Sensor connections, primary-sensor switches and tank events, newest first.</p>
            </div>
            <div class="page-actions">
                <button type="button" class="btn" id="markAllRead"><i class="fas fa-check-double" aria-hidden="true"></i> Mark all as read</button>
            </div>
        </div>

        <section class="card" aria-labelledby="notifListTitle">
            <div class="table-toolbar">
                <h2 id="notifListTitle" class="sr-only">All notifications</h2>
                <div class="seg" role="group" aria-label="Show">
                    <button type="button" class="seg-btn" data-filter="all" aria-pressed="true">All</button>
                    <button type="button" class="seg-btn" data-filter="unread" aria-pressed="false">Unread</button>
                    <button type="button" class="seg-btn" data-filter="warn" aria-pressed="false">Problems</button>
                </div>
                <span class="card-meta" id="notifMeta" aria-live="polite">Loading…</span>
            </div>
            <ul class="notif-page-list" id="notifPageList">
                <li class="notif-row"><span class="skeleton skeleton-line" style="width: 70%"></span><span class="skeleton skeleton-line" style="width: 25%"></span></li>
                <li class="notif-row"><span class="skeleton skeleton-line" style="width: 60%"></span><span class="skeleton skeleton-line" style="width: 20%"></span></li>
                <li class="notif-row"><span class="skeleton skeleton-line" style="width: 75%"></span><span class="skeleton skeleton-line" style="width: 22%"></span></li>
            </ul>
            <div class="card-foot">Shows the latest 25 events kept by the system.</div>
        </section>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="<?= sf_asset('js/notifications-page.js') ?>"></script>
</body>
</html>
