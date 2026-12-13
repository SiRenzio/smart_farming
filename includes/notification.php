<?php
require_once '../db.php';
/* Notification bell — rendered inside the top bar by includes/layout/shell_start.php.
   IDs are used by assets/js/notifications.js; keep them unchanged. */
?>
<div class="notification-wrapper">
    <button type="button" class="notification-bell icon-btn" id="notificationBell" aria-label="Notifications">
        <i class="fas fa-bell" aria-hidden="true"></i>
        <span class="notification-count" id="notification-count"></span>
    </button>

    <div class="notification-dropdown" id="notificationDropdown" role="region" aria-label="Recent notifications">
        <div class="notif-header">
            <strong>Notifications</strong>
            <a href="notifications.php">View all</a>
        </div>
        <div class="notif-list" id="notification-list"></div>
    </div>
</div>
<script src="../assets/js/notifications.js" defer></script>
