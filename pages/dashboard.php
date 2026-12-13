<?php
session_start();
require_once '../db.php';


if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);

// Fetch name of tanks
$tanks = [];
$stmt = $conn->prepare('SELECT liquidsensorID, liquidtankname FROM liquidsensorinfo');
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $tanks[] = $row;
}
$stmt->close();

// For sensor deployment table
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM deployment WHERE userID = ?";
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param("i", $_SESSION['userID']);
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch the actual data for the table
$deployedSql = "SELECT d.soilSensorID, s.sensorName, f.farmName, d.isConnected, d.nutritionID
                FROM deployment d
                LEFT JOIN sensorinfo s ON d.soilSensorID = s.soilSensorID
                LEFT JOIN farmlocation f ON d.locationID = f.locationID
                WHERE s.userID = ?
                ORDER BY d.deploymentID DESC 
                LIMIT ? OFFSET ?";

$stmt = $conn->prepare($deployedSql);
$stmt->bind_param("iii", $_SESSION['userID'], $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
$deployedResult = [];
while ($row = $result->fetch_assoc()) {
    $deployedResult[] = $row;
}
$stmt->close();

// Get the latest plant nutrition data for the dashboard
$depPlants = $conn->prepare('SELECT nutritionID FROM deployment WHERE userID = ? ORDER BY deploymentID DESC LIMIT 1');
$depPlants->bind_param('i', $_SESSION['userID']);
$depPlants->execute();
$result = $depPlants->get_result();
$latestNutritionID = null; 
if ($row = $result->fetch_assoc()) {
    $latestNutritionID = $row['nutritionID'];
}
$depPlants->close();

// Fetch map data for ALL deployed sensors (all users)
$mapSql = "SELECT 
            d.isConnected, 
            s.sensorName, 
            f.latitude, 
            f.longitude, 
            u.username,
            pn.nutritionSetName,
            pn.soilType,
            pn.growthStage,
            pn.meanMoistureThreshold,
            pn.numberOfPlants,
            pn.soilN,
            pn.soilP,
            pn.soilK, 
            pn.soilEC,
            pn.soilPH,
            pn.liquidVolume,
            GROUP_CONCAT(fert.fertilizerName SEPARATOR ' & ') AS fertilizerNames,
            pi.plantName,
            pi.plantVariety
           FROM deployment d
           JOIN sensorinfo s ON d.soilSensorID = s.soilSensorID
           JOIN farmlocation f ON d.locationID = f.locationID
           JOIN users u ON d.userID = u.userID
           LEFT JOIN plantnutrionneed pn ON d.nutritionID = pn.nutritionID
           LEFT JOIN fertilizer fert ON pn.nutritionID = fert.nutritionID
           LEFT JOIN plantinfo pi ON pn.plantID = pi.plantID
           WHERE s.sensorStatus = 1 
           AND s.isRegistered = 1
           AND f.latitude IS NOT NULL 
           AND f.longitude IS NOT NULL
           GROUP BY d.deploymentID";

$mapResult = $conn->query($mapSql);
$mapData = [];
if ($mapResult) {
    while ($row = $mapResult->fetch_assoc()) {
        $mapData[] = $row;
    }
}
$mapDataJSON = json_encode($mapData);

// Helper to keep filters in URL
function getFilterParams($excludePage = true) {
    $params = $_GET;
    if ($excludePage) unset($params['page']);
    return http_build_query($params);
}
?>

<?php
$connectedCount = 0;
foreach ($mapData as $m) {
    if ((int)$m['isConnected'] === 1) $connectedCount++;
}
$networkCount = count($mapData);

$pageTitle   = 'Dashboard';
$pageCss     = ['dashboard.css'];
$pageHead    = '<link rel="stylesheet" href="../assets/leaflet/leaflet.css" />';
$activeNav   = 'dashboard';
$pageContext = 'Dashboard';
$breadcrumb  = ['Overview' => 'dashboard.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="page-head">
            <div>
                <h1>Farm overview</h1>
                <p>Welcome back, <?php echo htmlspecialchars($shellUser); ?>. Here is how your soil, tanks and sensors are doing right now.</p>
            </div>
            <div class="page-actions">
                <a href="manage_sensors.php" class="btn"><i class="fas fa-paper-plane" aria-hidden="true"></i> Deploy a sensor</a>
                <a href="plants.php#add-plant" class="btn btn-primary"><i class="fas fa-plus" aria-hidden="true"></i> Add a plant</a>
            </div>
        </div>

        <section class="kpi-row" aria-label="Farm status">
            <a href="manage_sensors.php" class="kpi">
                <span class="kpi-label"><i class="fas fa-microchip" aria-hidden="true"></i>Active sensors</span>
                <span class="kpi-value" id="kpiSensors" data-live><span class="skeleton skeleton-value"></span></span>
                <span class="kpi-sub"><?= $connectedCount ?> of <?= $networkCount ?> network sensors connected</span>
            </a>
            <a href="sensors.php" class="kpi">
                <span class="kpi-label"><i class="fas fa-droplet" aria-hidden="true"></i>Avg soil moisture</span>
                <span class="kpi-value" id="kpiMoisture" data-live><span class="skeleton skeleton-value"></span></span>
                <span class="kpi-sub" id="kpiMoistureSub">Last 200 readings</span>
            </a>
            <a href="#tanks" class="kpi">
                <span class="kpi-label"><i class="fas fa-water" aria-hidden="true"></i>Lowest tank</span>
                <span class="kpi-value" id="kpiTank" data-live><span class="skeleton skeleton-value"></span></span>
                <span class="kpi-sub" id="kpiTankSub"><?= count($tanks) ?> liquid tanks</span>
            </a>
            <a href="plants.php" class="kpi">
                <span class="kpi-label"><i class="fas fa-flask" aria-hidden="true"></i>Active nutrition set</span>
                <span class="kpi-value is-text" id="kpiNutrition"><span class="skeleton skeleton-value"></span></span>
                <span class="kpi-sub" id="kpiNutritionSub">In use by the tanks</span>
            </a>
        </section>

        <div class="grid-12">
            <section class="card col-8" aria-labelledby="trendTitle">
                <div class="card-head">
                    <div>
                        <h2 id="trendTitle"><i class="fas fa-chart-line" aria-hidden="true"></i>Soil moisture trend</h2>
                        <p id="trendSub">Moisture (%) from your primary sensor. The shaded band is the target range of the active nutrition set.</p>
                    </div>
                    <a href="sensors.php" class="btn btn-sm btn-ghost">All readings</a>
                </div>
                <div class="card-body">
                    <div class="trend-wrap" id="trendWrap">
                        <span class="skeleton skeleton-block"></span>
                        <canvas id="moistureTrend" aria-label="Soil moisture over time" role="img" hidden></canvas>
                    </div>
                </div>
            </section>

            <section class="card col-4 alerts-card" aria-labelledby="alertsTitle">
                <div class="card-head">
                    <div>
                        <h2 id="alertsTitle"><i class="fas fa-bell" aria-hidden="true"></i>Recent alerts</h2>
                        <p>Sensor and tank events.</p>
                    </div>
                    <a href="notifications.php" class="btn btn-sm btn-ghost">View all</a>
                </div>
                <ul class="alert-list" id="alertList">
                    <li class="alert-row"><span class="skeleton skeleton-line" style="width: 90%"></span><span class="skeleton skeleton-line" style="width: 40%"></span></li>
                    <li class="alert-row"><span class="skeleton skeleton-line" style="width: 80%"></span><span class="skeleton skeleton-line" style="width: 35%"></span></li>
                    <li class="alert-row"><span class="skeleton skeleton-line" style="width: 85%"></span><span class="skeleton skeleton-line" style="width: 30%"></span></li>
                </ul>
            </section>

            <section class="card col-7 tank-container" id="tanks" aria-labelledby="tanksTitle">
                <div class="card-head">
                    <div>
                        <h2 id="tanksTitle"><i class="fas fa-water" aria-hidden="true"></i>Tank levels</h2>
                        <p>Live level of each tank. Open a tank to see its pump history.</p>
                    </div>
                    <div class="failsafe_btn">
                        <a href="failsafe.php" class="fsafe-btn btn btn-sm"><i class="fas fa-shield-halved" aria-hidden="true"></i> Timers</a>
                    </div>
                </div>
                <div class="card-body">
                <?php if ($tanks): ?>
                    <div class="tanks-wrapper">
                    <?php foreach ($tanks as $tank): ?>
                        <a href="view_tank_data.php?tankID=<?= $tank['liquidsensorID'] ?>" class="tank-card-btn">
                            <div class="tank-card is-loading-level">
                                <div class="tank" data-liquidsensor-id="<?= $tank['liquidsensorID'] ?>" aria-hidden="true">
                                    <div class="water"></div>
                                    <span class="level-text"></span>
                                </div>
                                <div class="tank-info">
                                    <div class="tank-name"><?php echo $tank['liquidtankname']; ?></div>
                                    <div class="tank-reading"><span class="tank-pct num">--</span><span class="tank-liters num"></span></div>
                                    <span class="pill pill-muted tank-state">Reading…</span>
                                </div>
                                <i class="fas fa-chevron-right tank-go" aria-hidden="true"></i>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty empty-state">
                        <div class="empty-icon"><i class="fas fa-water" aria-hidden="true"></i></div>
                        <h3>No tanks connected yet</h3>
                        <p>Tanks appear here once their level sensor is online.</p>
                    </div>
                <?php endif; ?>
                </div>
            </section>

            <section class="card col-5 sensors-deployment-section" aria-labelledby="deployTitle">
                <div class="card-head">
                    <div>
                        <h2 id="deployTitle"><i class="fas fa-microchip" aria-hidden="true"></i>Your deployed sensors</h2>
                        <p>Where each sensor is placed and whether it is connected.</p>
                    </div>
                </div>
                <?php if (empty($deployedResult)): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fas fa-microchip"></i></div>
                            <h3>No sensors deployed yet</h3>
                            <p>Deploy a sensor to a farm location to start collecting soil readings.</p>
                            <a href="manage_sensors.php" class="btn btn-primary"><i class="fas fa-paper-plane" aria-hidden="true"></i> Deploy a sensor</a>
                        </div>
                    <?php else: ?>
                        <div class="table-wrap table-compact">
                        <table class="deployment-table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-microchip"></i> Sensor</th>
                                    <th><i class="fas fa-map-marker-alt"></i> Location</th>
                                    <th><i class="fas fa-info-circle"></i> Status</th>
                                    <th><span class="sr-only">Plant nutrition</span></th>
                                </tr>
                            </thead>
                            <tbody id="userDeploymentTable">
                                <?php foreach ($deployedResult as $deployment): ?>
                                    <tr class="deployment-row">
                                        <td data-label="Sensor">
                                            <strong><?= htmlspecialchars($deployment['sensorName']) ?></strong>
                                            <i class="fas fa-chevron-down mobile-chevron"></i>
                                        </td>
                                        <td data-label="Location" class="expandable-cell"><?= htmlspecialchars($deployment['farmName']) ?></td>
                                        <td data-label="Status" class="expandable-cell">
                                            <?php if ((int)$deployment['isConnected'] === 1): ?>
                                                <span class="status connected pill pill-ok">Connected</span>
                                            <?php else: ?>
                                                <span class="status disconnected pill pill-danger">Disconnected</span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Action" class="expandable-cell">
                                            <a href="deployed_nutrition.php?nutritionID=<?php echo $latestNutritionID; ?>" class="action-btn btn-sm">
                                                <i class="fas fa-eye"></i> View data
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                        </div>
                        <?php if ($totalPages > 1): ?>
                            <div class="pagination-container">
                                <?php
                                    $queryParams = getFilterParams();
                                    $maxButtons = 5;
                                    $startPage = max(1, $page - 2);
                                    $endPage = min($totalPages, $startPage + $maxButtons - 1);

                                    if ($endPage - $startPage < $maxButtons - 1) {
                                        $startPage = max(1, $endPage - $maxButtons + 1);
                                    }
                                ?>

                                <a href="?<?php echo $queryParams; ?>&page=<?php echo max(1, $page - 1); ?>"
                                    class="pagination-link <?php echo ($page <= 1) ? 'disabled' : ''; ?>" aria-label="Previous page">
                                    <i class="fa fa-chevron-left"></i>
                                </a>

                                <a href="?<?php echo $queryParams; ?>&page=1"
                                    class="pagination-link <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    First
                                </a>

                                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                                    <a href="?<?php echo $queryParams; ?>&page=<?php echo $i; ?>"
                                        class="pagination-link <?php echo ($i == $page) ? 'active' : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>

                                <a href="?<?php echo $queryParams; ?>&page=<?php echo $totalPages; ?>"
                                    class="pagination-link <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                    Last
                                </a>

                                <a href="?<?php echo $queryParams; ?>&page=<?php echo min($totalPages, $page + 1); ?>"
                                    class="pagination-link <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>" aria-label="Next page">
                                    <i class="fa fa-chevron-right"></i>
                                </a>
                            </div>
                            <div class="pagination-info">
                                Page <?php echo $page; ?> of <?php echo $totalPages; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
            </section>

            <section class="card col-12 map-deployment-section" aria-labelledby="mapTitle">
                <div class="card-head">
                    <div>
                        <h2 id="mapTitle"><i class="fas fa-map-location-dot" aria-hidden="true"></i>Sensor map</h2>
                        <p>Every deployed sensor in the network. Tap a pin to see its nutrition set.</p>
                    </div>
                    <div class="map-legend">
                        <span class="legend-connected"><i class="fas fa-location-dot" aria-hidden="true"></i> Connected</span>
                        <span class="legend-disconnected"><i class="fas fa-location-dot" aria-hidden="true"></i> Disconnected</span>
                    </div>
                </div>
                <div class="card-body">
                    <div id="offline-map-banner" class="info-message" style="display: none;">
                        <i class="fas fa-wifi" aria-hidden="true"></i> You're offline. Map tiles can't load, but saved sensor pins still show.
                    </div>
                    <div id="dashboard-map" class="dashboard-map"></div>
                </div>
            </section>
        </div>

        <script>
            // Inject PHP Data into Global Window Object for JS
            window.sensorMapData = <?php echo $mapDataJSON; ?>;
        </script>

        <div id="nutritionModal" class="modal">
            <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="nutritionModalTitle">
                <div class="modal-header">
                    <h2 id="nutritionModalTitle">Deployed plant nutrition</h2>
                    <span class="close-modal" role="button" tabindex="0" aria-label="Close">&times;</span>
                </div>
                <div id="nutritionModalContent">
                    </div>
            </div>
        </div>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="../assets/leaflet/leaflet.js"></script>
    <script src="../assets/js/chart.umd.js"></script>
    <script src="<?= sf_asset('js/chart-theme.js') ?>"></script>
    <script src="../assets/js/dashboard.js"></script>
    <script src="<?= sf_asset('js/dashboard-overview.js') ?>"></script>
</body>
</html>
