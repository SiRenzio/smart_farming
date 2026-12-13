<?php
/**
 * Closes the app shell, adds the phone tab bar, the intel_api poller and the shell script.
 * Page scripts go after this include, followed by </body></html>.
 */
$activeNav = $activeNav ?? '';
$tabFor = [
    'dashboard' => 'home',
    'plants' => 'plants', 'add_plant' => 'plants',
    'sensors' => 'sensors', 'manage_sensors' => 'sensors', 'add_location' => 'sensors',
    'settings' => 'settings', 'notifications' => 'settings', 'tanks' => 'home',
];
$activeTab = $tabFor[$activeNav] ?? '';
$tabs = [
    'home'     => ['dashboard.php', 'fa-house', 'Home'],
    'plants'   => ['plants.php', 'fa-seedling', 'Plants'],
    'sensors'  => ['sensors.php', 'fa-chart-line', 'Sensors'],
    'settings' => ['failsafe.php', 'fa-shield-halved', 'Safety'],
];
?>
        </main>
    </div>
</div>

<nav class="tabbar" aria-label="Quick navigation">
    <?php foreach ($tabs as $key => [$href, $icon, $label]): ?>
        <a href="<?= $href ?>" class="tab"<?= $key === $activeTab ? ' aria-current="page"' : '' ?>>
            <i class="fas <?= $icon ?>"></i><span><?= $label ?></span>
        </a>
    <?php endforeach; ?>
</nav>

<?php include __DIR__ . '/../sensor_data_includes.php'; ?>
<script src="<?= sf_asset('js/app-shell.js') ?>" defer></script>
