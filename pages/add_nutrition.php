<?php
session_start();
require_once '../db.php';


if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

$plantID = $_GET['plantID'] ?? '';
$errors = [];
$success = '';
$plantName = '';

// Validate plantID and get plant info
if (!$plantID) {
    header('Location: plants.php');
    exit;
}

$stmt = $conn->prepare('SELECT plantName FROM plantinfo WHERE plantID = ? AND userID = ?');
$stmt->bind_param('ii', $plantID, $_SESSION['userID']);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header('Location: plants.php');
    exit;
}
$plant = $result->fetch_assoc();
$plantName = $plant['plantName'];
$stmt->close();

// Fetch Nutrition Sets for dropdown
$nutritionSets = [];
$savedSetsStmt = $conn->prepare('SELECT nutritionID, nutritionSetName, plantnutrionneed.plantID, plantName 
                                FROM plantnutrionneed 
                                LEFT JOIN plantinfo ON plantnutrionneed.plantID = plantinfo.plantID
                                WHERE plantnutrionneed.userID = ?');
$savedSetsStmt->bind_param('i', $_SESSION['userID']);
$savedSetsStmt->execute();
$savedSets = $savedSetsStmt->get_result();
while ($row = $savedSets->fetch_assoc()) {
    $nutritionSets[] = $row;
}
$savedSets->close();

//Default values for fertilizer fields
$vegetativeDefaults = [
    'fertilizer' => ['Nitrabor', 'Unik16', 'WINNER'],
    'fertilizerAmount' => [1.5, 1.4, 1.6]
];

$lateVegetativeDefaults = [
    'fertilizer' => ['Nitrabor', 'Unik16', 'WINNER'],
    'fertilizerAmount' => [0.3, 0.5, 0.5]
];

$flowringToFruitingDefaults = [
    'fertilizer' => ['Nitrabor', 'Unik16', 'WINNER'],
    'fertilizerAmount' => [0.5, 0.2, 1.0]
];

$harvestingDefaults = [
    'fertilizer' => ['Nitrabor', 'Unik16', 'WINNER'],
    'fertilizerAmount' => [0.1, 0.1, 0.3]
];

$moistureThresholdValues = [
    'sandyClayLoam' => '26% | 31% | 36%',
    'loam' => '21% | 26% | 31%',
    'sandyClay' => '33% | 38% | 43%',
    'siltLoam' => '20% | 25% | 30%',
    'silt' => '17% | 22% | 27%',
    'clayLoam' => '30% | 35% | 40%',
    'siltyClayLoam' => '29% | 34% | 39%'
];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nutritionSetName = trim($_POST['nutritionSetName'] ?? '');
    $growthStage = $_POST['growthStage'] ?? '';
    $soilN = $_POST['soilN'] ?? '';
    $soilP = $_POST['soilP'] ?? '';
    $soilK = $_POST['soilK'] ?? '';
    $soilEC = $_POST['soilEC'] ?? '';
    $soilPH = $_POST['soilPH'] ?? '';
    $liquidVolume = $_POST['liquidVolume'] ?? '';
    $fertilizers = $_POST['fertilizer'] ?? [];
    $fertilizerAmounts = $_POST['fertilizerAmount'] ?? [];
    $soilType = $_POST['soilType'] ?? '';
    $numberOfPlants = $_POST['numberOfPlants'] ?? '';

    // Validate required fields
    if (!$nutritionSetName || !$growthStage || !$soilType || !$numberOfPlants) {
        $errors[] = 'All fields with asterisk are required.';
    }


    $moistureThreshold = 0;
    switch ($soilType) {
        case 'sandyClayLoam':
            $moistureThreshold = 26;
            break;
        case 'loam':
            $moistureThreshold = 21;
            break;
        case 'sandyClay':
            $moistureThreshold  = 33;
            break;
        case 'siltLoam':
            $moistureThreshold = 20;
            break;
        case 'silt':
            $moistureThreshold  = 17;
            break;
        case 'clayLoam':
            $moistureThreshold = 30;
            break;
        case 'siltyClayLoam':
            $moistureThreshold = 29;
            break;
        default:
            $errors[] = 'Invalid soil type selected.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO plantnutrionneed (userID, nutritionSetName, plantID, soilType, meanMoistureThreshold, growthStage, numberOfPlants, soilN, soilP, soilK, soilEC, soilPH, liquidVolume) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        if ($stmt === null) {
            $errors[] = 'Invalid SQL statement. Please try again.';
        } else {
            // Debug: Show the final SQL statement
            $finalSQL = getFinalSQL('INSERT INTO plantnutrionneed (userID, nutritionSetName, plantID, soilType, meanMoistureThreshold, growthStage, numberOfPlants, soilN, soilP, soilK, soilEC, soilPH, liquidVolume) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', 'isisisiiiidd', [$nutritionSetName, $plantID, $soilType, $moistureThreshold, $growthStage, $numberOfPlants, $soilN, $soilP, $soilK, $soilEC, $soilPH, $liquidVolume]);
            
            try {
                $stmt->bind_param('isisissiiiidd', $_SESSION['userID'], $nutritionSetName, $plantID, $soilType, $moistureThreshold, $growthStage, $numberOfPlants, $soilN, $soilP, $soilK, $soilEC, $soilPH, $liquidVolume);
            } catch (Exception $e) {
                $errors[] = 'Failed to bind parameters: ' . $e->getMessage();
                $errors[] = 'Debug SQL: ' . $finalSQL;
            }
        }
        if ($stmt->execute()) {
            $nutritionID = $conn->insert_id; // Get the auto-generated ID

            for ($i = 0; $i < count($fertilizers); $i++) {
                $fertilizer = trim($fertilizers[$i]);
                $fertToLower = strtolower($fertilizer);
                $amount = trim($fertilizerAmounts[$i]);
                if ($fertilizer && $amount) {
                    if ($fertToLower === 'nitrabor') {
                        $stmt = $conn->prepare('INSERT INTO fertilizer (liquidsensorID, nutritionID, fertilizerName, fertilizerAmount) VALUES (2, ?, ?, ?)');
                        $stmt->bind_param('isd', $nutritionID, $fertilizer, $amount);
                        $stmt->execute();
                        $stmt->close();
                    }
                    else if ($fertToLower === 'unik16' || $fertToLower === '16-16-16' || $fertToLower === 'winner') {
                        $stmt = $conn->prepare('INSERT INTO fertilizer (liquidsensorID, nutritionID, fertilizerName, fertilizerAmount) VALUES (3, ?, ?, ?)');
                        $stmt->bind_param('isd', $nutritionID, $fertilizer, $amount);
                        $stmt->execute();
                        $stmt->close();
                    }
                    else {
                        $errors[] = 'Unknown fertilizer: ' . htmlspecialchars($fertilizer) . '. Please use "Nitrabor", "Unik16", "16-16-16", or "Winner".';
                    }
                }
            }
            
            $success = 'Nutrition needs added successfully! <a href="view_nutrition.php?plantID=' . $plantID . '">View nutrition details</a>, <a href="plants.php">View all plants</a> or <a href="manage_sensors.php">Deploy a sensor</a>.';
            $_SESSION['success'] = $success;
            header('Location: add_nutrition.php?plantID=' . $plantID);
            exit;
        } else {
            $errors[] = 'Failed to add nutrition needs. Please try again.';
        }
        $stmt->close();
    }
}
?>

<?php
$pageTitle   = 'Add nutrition set';
$pageCss     = ['add_nutrition.css'];
$activeNav   = 'plants';
$pageContext = 'Add nutrition set';
$breadcrumb  = ['Crops' => 'plants.php', 'My plants' => 'plants.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="form-page form-container">
            <div class="page-head form-header">
                <div>
                    <a href="view_nutrition.php?plantID=<?php echo $plantID; ?>" class="back-link"><i class="fas fa-arrow-left"></i> Nutrition sets</a>
                    <h1>Add a nutrition set</h1>
                    <p>Set the soil conditions and fertilizer mix this plant needs at its growth stage.</p>
                </div>
                <div class="plant-info context-chip">
                    <i class="fas fa-seedling"></i> <span><?php echo htmlspecialchars($plantName); ?></span>
                </div>
            </div>

            <div class="message-container"><?php if ($errors): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div><?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
                    </div>
                <?php endif; ?><?php if (isset($_SESSION['success'])): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> <div><?php echo $_SESSION['success'] ?></div>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?></div>

            <form method="post" action="add_nutrition.php?plantID=<?php echo $plantID; ?>" id="addNutritionForm" class="card card-pad">

                <fieldset class="form-section">
                    <legend>Start from a saved set <span class="optional">(optional)</span></legend>
                    <div class="form-group full-width">
                        <label for="saved-nutrition-set">
                            <i class="fas fa-floppy-disk"></i> Saved nutrition set
                        </label>
                        <select name="savedNutritionSetName" id="saved-nutrition-set" class="dropdown">
                            <?php if (!empty($nutritionSets)): ?>
                                <option value="">Select a saved nutrition set</option>
                                <?php foreach ($nutritionSets as $set): ?>
                                    <option value="<?php echo htmlspecialchars($set['nutritionID']); ?>">
                                        <?php echo htmlspecialchars($set['nutritionSetName']); ?> - <?php echo htmlspecialchars($set['plantName']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">No saved nutrition sets yet</option>
                            <?php endif; ?>
                        </select>
                        <p class="form-hint">Choosing a set fills in the fields below. You can still change them.</p>
                    </div>
                </fieldset>

                <fieldset class="form-section">
                    <legend>About this set</legend>
                    <div class="form-group full-width">
                        <label for="nutritionSetName">
                            <i class="fas fa-pen"></i> Set name <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="nutritionSetName"
                            name="nutritionSetName"
                            placeholder="e.g. Tomato – early growth"
                            required
                        >
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="soil-type">
                                <i class="fas fa-layer-group"></i> Soil type <span class="required">*</span>
                            </label>
                            <select name="soilType" class="dropdown" id="soil-type" required>
                                <option value="">Select soil type</option>
                                <option value="sandyClayLoam">Sandy clay loam</option>
                                <option value="loam">Loam</option>
                                <option value="sandyClay">Sandy clay</option>
                                <option value="siltLoam">Silt loam</option>
                                <option value="silt">Silt</option>
                                <option value="clayLoam">Clay loam</option>
                                <option value="siltyClayLoam">Silty clay loam</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="plant-stage">
                                <i class="fas fa-tree"></i> Growth stage <span class="required">*</span>
                            </label>
                            <select name="growthStage" class="dropdown" id="plant-stage" required>
                                <option value="">Select growth stage</option>
                                <option value="vegetative">Vegetative (3-15 Days)</option>
                                <option value="lateVegetative">Late Vegetative (16-45 Days)</option>
                                <option value="floweringToFruiting">Flowering to Fruiting (46-55 Days)</option>
                                <option value="harvesting">Harvesting (56+ Days)</option>
                            </select>
                        </div>
                    </div>

                    <div class="reference-row">
                        <div class="reference">
                            <span class="reference-label"><i class="fas fa-tint"></i> Soil moisture targets</span>
                            <p id="soil-moisture-display" class="empty-moisture-warning">Please Select a Soil Type</p>
                        </div>
                        <div class="reference">
                            <span class="reference-label"><i class="fas fa-thermometer-half"></i> Soil temperature (°C)</span>
                            <p class="temp">30° | 31°-34° | 35°</p>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-section form-grid">
                    <legend>Fertilizer</legend>
                    <p class="form-hint fert-hint">Pick a growth stage first to see the fertilizers for it.</p>
                    <div id="fertilizerContainer"></div>

                    <button class="add-fert-btn" type="button" onclick="addFertilizer()">
                        <i class="fas fa-plus"></i> Add fertilizer
                    </button>
                </fieldset>

                <fieldset class="form-section">
                    <legend>Plant and soil targets</legend>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="numberOfPlants">
                                <i class="fas fa-seedling"></i> Number of plants <span class="required">*</span>
                            </label>
                            <input
                                type="number"
                                id="numberOfPlants"
                                name="numberOfPlants"
                                required
                                step="any"
                                placeholder="e.g. 40"
                                value="<?php echo htmlspecialchars($_POST['numberOfPlants'] ?? ''); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="liquidVolume">
                                <i class="fas fa-water"></i> Liquid volume (mL)
                            </label>
                            <input
                                type="number"
                                id="liquidVolume"
                                name="liquidVolume"
                                step="any"
                                placeholder="e.g. 500"
                                value="<?php echo htmlspecialchars($_POST['liquidVolume'] ?? ''); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="soilN">
                                <i class="fas fa-leaf"></i> Nitrogen (N)
                            </label>
                            <input
                                type="number"
                                id="soilN"
                                name="soilN"
                                step="any"
                                placeholder="N value"
                                value="<?php echo htmlspecialchars($_POST['soilN'] ?? ''); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="soilP">
                                <i class="fas fa-seedling"></i> Phosphorus (P)
                            </label>
                            <input
                                type="number"
                                id="soilP"
                                name="soilP"
                                step="any"
                                placeholder="P value"
                                value="<?php echo htmlspecialchars($_POST['soilP'] ?? ''); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="soilK">
                                <i class="fas fa-tree"></i> Potassium (K)
                            </label>
                            <input
                                type="number"
                                id="soilK"
                                name="soilK"
                                step="any"
                                placeholder="K value"
                                value="<?php echo htmlspecialchars($_POST['soilK'] ?? ''); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="soilEC">
                                <i class="fas fa-bolt"></i> Electrical conductivity (EC)
                            </label>
                            <input
                                type="number"
                                id="soilEC"
                                name="soilEC"
                                step="any"
                                placeholder="EC value"
                                value="<?php echo htmlspecialchars($_POST['soilEC'] ?? ''); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="soilPH">
                                <i class="fas fa-flask"></i> Soil pH
                            </label>
                            <input
                                type="number"
                                id="soilPH"
                                name="soilPH"
                                step="any"
                                placeholder="0.0 – 14.0"
                                value="<?php echo htmlspecialchars($_POST['soilPH'] ?? ''); ?>"
                            >
                        </div>
                    </div>
                </fieldset>

                <div class="form-actions">
                    <button type="reset" class="reset-btn">
                        <i class="fas fa-undo"></i> Clear form
                    </button>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-check"></i> Save nutrition set
                    </button>
                </div>
            </form>
        </div>
    <script>
        const fertilizerDefaults = {
            vegetative: <?php echo json_encode($vegetativeDefaults); ?>,
            lateVegetative: <?php echo json_encode($lateVegetativeDefaults); ?>,
            floweringToFruiting: <?php echo json_encode($flowringToFruitingDefaults); ?>,
            harvesting: <?php echo json_encode($harvestingDefaults); ?>
        };
        const moistureThresholdValues = <?php echo json_encode($moistureThresholdValues); ?>;
    </script>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="../assets/js/nutrition.js"></script>
</body>
</html>
