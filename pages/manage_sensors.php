<?php
session_start();
require_once '../db.php';


if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

// Fetch sensors
$sensors = $conn->query("
    SELECT s.soilSensorID AS primaryID, s.*, sd.*, f.*, d.*
    FROM sensorinfo s
    LEFT JOIN sensordata sd 
        ON sd.SensorDataID = (
            SELECT sd2.SensorDataID
            FROM sensordata sd2
            WHERE sd2.SoilSensorID = s.soilSensorID
            ORDER BY sd2.SensorDataID DESC
            LIMIT 1
        )
    LEFT JOIN farmlocation f 
        ON sd.locationID = f.locationID
    LEFT JOIN deployment d 
        ON s.soilSensorID = d.soilSensorID
    ORDER BY s.soilSensorID ASC
");

// Fetch all farm locations
$locations = [];
$mapResult = $conn->prepare("SELECT locationID, farmName FROM farmlocation WHERE userID = ?");
$mapResult->bind_param("i", $_SESSION['userID']);
$mapResult->execute();
$result = $mapResult->get_result();

while ($row = $result->fetch_assoc()) {
    $locations[] = $row;
}

// Register Sensor Handling
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sensorName']) && isset($_POST['modalSensorID'])) {
    $sensorName = trim($_POST['sensorName'] ?? '');
    $sensorID = trim($_POST['modalSensorID']);

    if (empty($sensorName)) {
        $error = "Sensor name is required.";
    } else {
        $stmt = $conn->prepare("UPDATE sensorinfo SET userID = ?, sensorName = ?, isRegistered = 1, dateAdded = NOW() WHERE soilSensorID = ?");
        $stmt->bind_param("isi", $_SESSION['userID'], $sensorName, $sensorID);

        if ($stmt->execute()) {
            $success = "Sensor registered successfully.";
            $_SESSION['success'] = $success;
            header("Location: manage_sensors.php");
            exit;
        } else {
            $error = "Error registering sensor: " . $conn->error;
        }

        $stmt->close();
    }
}

// Unregister Sensor 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'unregister' && isset($_POST['unregisterSensorID'])) {
    $sensorID = trim($_POST['unregisterSensorID']);

    $stmt = $conn->prepare("
        UPDATE sensorinfo 
        SET 
            userID = NULL, 
            sensorName = NULL, 
            sensorStatus = 0, 
            isRegistered = 0
        WHERE soilSensorID = ?
    ");
    
    $stmt->bind_param("i", $sensorID);

    if ($stmt->execute()) {
        $stmt->close();

        $stmtDelete = $conn->prepare("DELETE FROM deployment WHERE soilSensorID = ?");
        $stmtDelete->bind_param("i", $sensorID);

        if ($stmtDelete->execute()) {
            $_SESSION['success'] = "Sensor unregistered and its deployment cleared successfully.";
        }
        else {
            $error = "Sensor unregistered, but error clearing deployment: " . $conn->error;
        }
        $stmtDelete->close();
    } else {
        $error = "Error unregistering sensor: " . $conn->error;
        $stmt->close();
    }
    
    // Redirect to prevent form resubmission on page refresh
    header("Location: manage_sensors.php");
    exit;
}
?>

<?php
$pageTitle   = 'Manage sensors';
$pageCss     = ['manage_sensors.css'];
$activeNav   = 'manage_sensors';
$pageContext = 'Manage sensors';
$breadcrumb  = ['Sensors' => 'sensors.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="page-head">
            <div>
                <h1>Manage sensors</h1>
                <p>Register new sensors, place them at a farm location, and choose the primary sensor. Status updates live.</p>
            </div>
            <div class="page-actions">
                <a href="view_nutrition.php" class="btn"><i class="fas fa-seedling"></i> Nutrition sets</a>
                <a href="add_sensor_location.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add farm location</a>
            </div>
        </div>

        <div class="message-container"><?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?><?php if (isset($_SESSION['success'])): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['success']) ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?></div>

        <ul class="state-legend" aria-label="What the colours mean">
            <li><span class="dot dot-ok"></span> Online or connected</li>
            <li><span class="dot dot-warn"></span> Needs registering</li>
            <li><span class="dot dot-danger"></span> Offline</li>
        </ul>

        <div class="sensors-container">
            <div class="empty-state card" style="display: none;">
                <div class="empty-icon"><i class="fas fa-microchip"></i></div>
                <h3>No sensors found</h3>
                <p>Power on a sensor and connect it to the network. It will appear here automatically.</p>
            </div>
            <?php while ($sensor = $sensors->fetch_assoc()): ?>
                <div class="sensor-box" data-sensor-id="<?= htmlspecialchars($sensor['primaryID']) ?>">
                    <div class="sb-head">
                        <div class="icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <div class="sb-title">
                            <label class="sensor-label">
                                <span class="sensor-name"><?= htmlspecialchars($sensor['sensorName'] ?? 'Unknown') ?></span>
                            </label>
                            <div class="online">
                                <div class="indicator"></div>
                                <p class="status-text">Offline</p>
                            </div>
                        </div>
                        <div class="checkbox-wrapper">
                            <input type="checkbox"
                                id="cb-<?= $sensor['primaryID'] ?>"
                                name="sensor[]"
                                value="<?= $sensor['primaryID'] ?>"
                                onchange="toggleLocation(this)"
                                class="sensor-checkbox">
                            <label for="cb-<?= $sensor['primaryID'] ?>" class="toggle-label">Set up</label>
                        </div>
                    </div>

                    <div class="sb-badges">
                        <div class="primary-indicator">
                            <i class="fas fa-star"></i>
                            <span>Primary sensor</span>
                        </div>
                        <div class="primary-btn">
                            <button data-id="<?= htmlspecialchars($sensor['primaryID'] ?? '') ?>" onclick="switchPrimary(this)">
                                <i class="fas fa-arrow-right-arrow-left"></i>
                                Make primary
                            </button>
                        </div>
                    </div>

                    <div class="sb-body">
                        <div class="online-text" style="display: none;">
                            <i class="fas fa-circle-check"></i>
                            <span>Online and ready. Turn on <strong>Set up</strong> to choose a farm location.</span>
                        </div>
                        <div class="offline-text" style="display: none;">
                            <i class="fas fa-circle-exclamation"></i>
                            <span>Offline. Check that the sensor has power and is connected to the network.</span>
                        </div>
                        <div class="configured-text" style="display: none;">
                            <div><i class="fas fa-user"></i> <span>Deployed by <strong class="display-user"></strong></span></div>
                            <div><i class="fas fa-map-marker-alt"></i> <span>Location: <strong class="display-location-name"></strong></span></div>
                        </div>
                        <div class="unregistered-text" style="display: none;">
                            <i class="fas fa-circle-question"></i>
                            <span>Not registered yet. Register it with a name before setting it up.</span>
                        </div>
                        <span class="location" style="display: none;"></span>
                        <div class="location-select">
                            <label class="form-label" for="loc-<?= $sensor['primaryID'] ?>">Farm location</label>
                            <select id="loc-<?= $sensor['primaryID'] ?>" name="location[<?= $sensor['primaryID'] ?>]">
                                <?php if (!empty($locations)): ?>
                                    <option value="">Select farm location</option>
                                    <?php foreach ($locations as $loc): ?>
                                        <option value="<?= $loc['locationID'] ?>">
                                            <?= htmlspecialchars($loc['farmName']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">No locations yet. Add a farm location first.</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="sb-actions">
                        <button type="button" class="send-button" onclick="connectSensor(this)" disabled>Connect</button>
                        <button class="disconnect" style="display: none;" data-id="<?= htmlspecialchars($sensor['primaryID'] ?? '') ?>" data-location-id="<?= htmlspecialchars($sensor['locationID'] ?? '') ?>" onclick="disconnectSensor(this)">Disconnect</button>
                        <button class="register" style="display: none;" onclick="registerSensor(<?= $sensor['primaryID'] ?>)">Register</button>

                        <form action="manage_sensors.php" method="POST" class="unregister-form" style="display: none;">
                            <input type="hidden" name="action" value="unregister">
                            <input type="hidden" name="unregisterSensorID" value="<?= htmlspecialchars($sensor['primaryID']) ?>">
                            <button type="submit" class="unregister-btn" data-danger data-confirm="Unregister this sensor?|Its name and deployment will be cleared. The sensor will show as unregistered until someone registers it again.|Unregister sensor">
                                Unregister
                            </button>
                        </form>
                    </div>

                    <div class="add-sensor-modal" style="display: none;" role="dialog" aria-label="Register sensor">
                        <div class="modal-header">
                            <div class="icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div>
                                <h2>Register sensor</h2>
                                <div class="modal-description">
                                    <p>Give the sensor a name you'll recognise in the field.</p>
                                </div>
                            </div>
                        </div>
                        <div class="close">
                            <i class="fas fa-times" onclick="closeRegisterModal()" role="button" tabindex="0" aria-label="Close"></i>
                        </div>
                        <form action="manage_sensors.php" method="post">
                            <div class="form-group">
                                <label for="sensorName-<?= $sensor['primaryID'] ?>" class="form-label">Sensor name *</label>
                                <input type="text"
                                    id="sensorName-<?= $sensor['primaryID'] ?>"
                                    name="sensorName"
                                    class="form-input"
                                    placeholder="e.g. North field sensor"
                                    value="<?php echo htmlspecialchars($_POST['sensorName'] ?? ''); ?>">
                            </div>
                            <input type="hidden" value="<?= $sensor['primaryID'] ?>" name="modalSensorID">
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-check"></i> Register sensor
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
            <div id="modal-backdrop" class="modal-backdrop" style="display:none;"></div>
        </div>

    <div id="app-loading">
        <div class="loader">
            <i class="fas fa-circle-notch fa-spin"></i>
            <p>Loading sensors…</p>
        </div>
    </div>
<script>
    SF.confirmRules.push(
        { sel: '.disconnect', danger: true, ok: 'Disconnect sensor',
          title: 'Disconnect this sensor?',
          body: function (el) { var b = el.closest('.sensor-box'); var n = b && b.querySelector('.sensor-name'); return (n ? n.textContent.trim() + ' will' : 'The sensor will') + ' stop sending readings for its farm location until you connect it again.'; } },
        { sel: '.primary-btn button', ok: 'Make primary',
          title: 'Make this the primary sensor?',
          body: 'The tanks will use this sensor\'s readings to decide watering and mixing.' }
    );
</script>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="../assets/js/manage_sensors.js" defer></script>
</body>
</html>
