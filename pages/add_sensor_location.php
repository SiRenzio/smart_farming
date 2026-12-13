<?php
session_start();
require_once '../db.php';


if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sensorLocation = trim($_POST['sensorLocation'] ?? '');
    $latitude = $_POST['latitude'] ?? '';
    $longitude = $_POST['longitude'] ?? '';

    // Validate
    if (!$sensorLocation) {
        $errors[] = 'Sensor location name is required.';
    }
    if ($latitude === '' || $longitude === '') {
        $errors[] = 'Please pin and confirm a location on the map.';
    }

    if (!$errors) {
        // Insert sensor location to farmlocation table with coordinates
        $sensorlocstmt = $conn->prepare('INSERT INTO farmlocation (userID, farmName, latitude, longitude, dateAdded) VALUES (?, ?, ?, ?, NOW())');
        $sensorlocstmt->bind_param('isdd', $_SESSION['userID'], $sensorLocation, $latitude, $longitude);
        
        if ($sensorlocstmt->execute()) {
            $success = 'Sensor location and coordinates added successfully.';
        } else {
            $errors[] = 'Failed to add location: ' . $conn->error . ' (Error Code: ' . $conn->errno . ')';
        }
        $sensorlocstmt->close();
    }
}
?>

<?php
$pageTitle   = 'Add farm location';
$pageCss     = ['add_sensor_location.css'];
$pageHead    = '<link href="../assets/leaflet/leaflet.css" rel="stylesheet" />';
$activeNav   = 'add_location';
$pageContext = 'Farm locations';
$breadcrumb  = ['Sensors' => 'sensors.php', 'Manage sensors' => 'manage_sensors.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="form-page location-page">
            <div class="page-head">
                <div>
                    <a href="manage_sensors.php" class="back-link"><i class="fas fa-arrow-left"></i> Manage sensors</a>
                    <h1>Add a farm location</h1>
                    <p>Name the place and pin it on the map. You'll pick this location when you deploy a sensor.</p>
                </div>
            </div>

            <?php if ($errors): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div><?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <div><?php echo $success; ?> <a href="manage_sensors.php">Deploy a sensor here</a>.</div>
                </div>
            <?php endif; ?>

            <form method="post" action="add_sensor_location.php" id="locationForm" class="loc-layout">

                <section class="card loc-controls">
                    <div id="offline-banner" class="info-message" style="display: none;">
                        <i class="fas fa-wifi"></i>
                        <span>You're offline. Map images won't load, but you can still drag the pin or use GPS to set the location.</span>
                    </div>

                    <div class="step">
                        <span class="step-num" aria-hidden="true">1</span>
                        <div class="step-body">
                            <div class="form-group">
                                <label for="sensorLocation">Location name <span class="required">*</span></label>
                                <input type="text"
                                       id="sensorLocation"
                                       name="sensorLocation"
                                       class="form-input"
                                       placeholder="e.g. Field 1, Rice paddy east"
                                       value="<?php echo htmlspecialchars($_POST['sensorLocation'] ?? ''); ?>"
                                       required>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" id="latitude" name="latitude" value="">
                    <input type="hidden" id="longitude" name="longitude" value="">

                    <div class="step">
                        <span class="step-num" aria-hidden="true">2</span>
                        <div class="step-body">
                            <label class="form-label" for="map-search">Find the spot <span class="required">*</span></label>
                            <p class="form-hint step-hint">Search for a place, use your phone's location, or drag the pin on the map.</p>

                            <div class="search-container">
                                <i class="fas fa-magnifying-glass search-icon"></i>
                                <input type="text" id="map-search" class="search-input form-input" placeholder="Search a place (e.g. Iloilo)" autocomplete="off">
                                <div id="suggestions" class="suggestions-list"></div>
                            </div>
                            <button type="button" id="btn-pin-me" class="btn-pin-me">
                                <i class="fas fa-location-arrow"></i> Use my location
                            </button>

                            <div class="coord-box">
                                <span class="coord-label">Pin position</span>
                                <div class="coord-display" id="coord-display">Lat: -, Lon: -</div>
                            </div>
                            <button type="button" id="btn-confirm" class="btn-confirm">
                                Confirm Location
                            </button>
                        </div>
                    </div>

                    <div class="step step-last">
                        <span class="step-num" aria-hidden="true">3</span>
                        <div class="step-body">
                            <p class="form-hint step-hint">Save becomes available after you confirm the pin.</p>
                            <div class="form-actions">
                                <a href="manage_sensors.php" class="btn">Cancel</a>
                                <button type="submit" class="submit-btn" id="submit-btn" disabled>
                                    <i class="fas fa-check"></i> Save location
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="card loc-map" aria-label="Map">
                    <div class="card-head">
                        <div>
                            <h2><i class="fas fa-map-location-dot" aria-hidden="true"></i> Map</h2>
                            <p class="loc-map-hint">Drag the pin to the exact spot in your field</p>
                        </div>
                    </div>
                    <div id="map"></div>
                </section>
            </form>
        </div>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="../assets/leaflet/leaflet.js"></script>
    <script src="../assets/js/add_farm_location.js"></script>
</body>
</html>
