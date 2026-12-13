<?php
session_start();
require_once '../db.php';


if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

$plantID = $_GET['plantID'] ?? '';
$plantName = '';
$nutritionData = [];
$fertilizerData = [];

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

// Get nutrition data for this plant
$stmt = $conn->prepare('SELECT * FROM plantnutrionneed WHERE plantID = ? AND userID = ? ORDER BY nutritionSetName ASC, nutritionID ASC');
$stmt->bind_param('ii', $plantID, $_SESSION['userID']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $nutritionData[] = $row;
}
$stmt->close();

foreach ($nutritionData as $nutrition) {
    $stmt = $conn->prepare('SELECT fertilizerName, fertilizerAmount FROM fertilizer WHERE nutritionID = ?');
    $stmt->bind_param('i', $nutrition['nutritionID']);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($fertRow = $res->fetch_assoc()) {
        $fertilizerData[$nutrition['nutritionID']][] = $fertRow;
    }
    $stmt->close();

    $fertList = isset($fertilizerData[$nutrition['nutritionID']]) 
    ? json_encode($fertilizerData[$nutrition['nutritionID']]) 
    : json_encode([]);
}
?>

<?php
// Display labels only (stored values are unchanged)
$stageLabels = ['vegetative' => 'Vegetative', 'lateVegetative' => 'Late vegetative', 'floweringToFruiting' => 'Flowering to fruiting', 'harvesting' => 'Harvesting'];
$soilLabels  = ['sandyClayLoam' => 'Sandy clay loam', 'loam' => 'Loam', 'sandyClay' => 'Sandy clay', 'siltLoam' => 'Silt loam', 'silt' => 'Silt', 'clayLoam' => 'Clay loam', 'siltyClayLoam' => 'Silty clay loam'];

$pageTitle   = 'Nutrition sets';
$pageCss     = ['view_nutrition.css'];
$activeNav   = 'plants';
$pageContext = 'Nutrition sets';
$breadcrumb  = ['Crops' => 'plants.php', 'My plants' => 'plants.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="page-head">
            <div>
                <a href="plants.php" class="back-link"><i class="fas fa-arrow-left"></i> My plants</a>
                <h1>Nutrition sets</h1>
                <p>Soil conditions and fertilizer for each growth stage. Press <strong>Use</strong> to send a set to the tank system.</p>
            </div>
            <div class="page-actions">
                <span class="plant-info context-chip"><i class="fas fa-seedling"></i> <span><?php echo htmlspecialchars($plantName); ?></span></span>
                <a href="add_nutrition.php?plantID=<?php echo $plantID; ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add nutrition set
                </a>
            </div>
        </div>

        <?php if (empty($nutritionData)): ?>
            <section class="card">
                <div class="empty-state">
                    <div class="icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>No nutrition sets yet</h3>
                    <p>Add a nutrition set so the system knows what this plant needs.</p>
                    <a href="add_nutrition.php?plantID=<?php echo $plantID; ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add nutrition set
                    </a>
                </div>
            </section>
        <?php else: ?>
            <section class="nutrition-container card">
                <div class="table-wrap">
                <table class="nutrition-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-layer-group"></i> Soil type</th>
                            <th><i class="fas fa-water"></i> Moisture (%)</th>
                            <th><i class="fas fa-tree"></i> Growth stage</th>
                            <th><i class="fas fa-thermometer-half"></i> Temperature</th>
                            <th><i class="fas fa-leaf"></i> Nitrogen (N)</th>
                            <th><i class="fas fa-sack-xmark"></i> Fertilizer</th>
                            <th><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $currentSetName = '';
                        foreach ($nutritionData as $nutrition):
                            if ($currentSetName !== $nutrition['nutritionSetName']):
                                $currentSetName = $nutrition['nutritionSetName'];
                        ?>
                            <tr class="nutrition-set-name">
                                <td colspan="7">
                                    <i class="fas fa-layer-group set-icon"></i> <?php echo htmlspecialchars($currentSetName); ?>
                                </td>
                            </tr>
                            <?php endif; ?>

                            <tr class="nutrition-values">
                                <td class="first-col">
                                    <div class="mobile-accordion-header" onclick="this.closest('tr').classList.toggle('expanded')">
                                        <span>
                                            <i class="fas fa-tree"></i>
                                            <?php echo htmlspecialchars($stageLabels[$nutrition['growthStage']] ?? ($nutrition['growthStage'] ?? 'All Stages')); ?>
                                        </span>
                                        <i class="fas fa-chevron-down chevron-icon"></i>
                                    </div>
                                    <div class="td-content" data-label="Soil Type">
                                        <?php echo $nutrition['soilType'] !== null ? htmlspecialchars($soilLabels[$nutrition['soilType']] ?? $nutrition['soilType']) : '-'; ?>
                                    </div>
                                </td>
                                <td data-label="Moisture Threshold" class="numeric-value"><?php echo $nutrition['meanMoistureThreshold'] !== null ? htmlspecialchars($nutrition['meanMoistureThreshold']) . " | " . htmlspecialchars($nutrition['meanMoistureThreshold'] + 5) . " | " . htmlspecialchars($nutrition['meanMoistureThreshold'] + 10) : '-'; ?></td>
                                <td data-label="Growth Stage" class="desktop-stage-cell"><?php echo $nutrition['growthStage'] !== null ? htmlspecialchars($stageLabels[$nutrition['growthStage']] ?? $nutrition['growthStage']) : '-'; ?></td>
                                <td data-label="Temperature" class="numeric-value">30° | 31°-34° | 35°</td>
                                <td data-label="Nitrogen (N)" class="numeric-value"><?php echo $nutrition['soilN'] !== null ? htmlspecialchars($nutrition['soilN']) : '-'; ?></td>
                                <td data-label="Fertilizer">
                                    <?php
                                        if (isset($fertilizerData[$nutrition['nutritionID']])) {
                                            foreach ($fertilizerData[$nutrition['nutritionID']] as $fertilizer) {
                                                echo '<span class="fert-badge">'
                                                    . htmlspecialchars($fertilizer['fertilizerName'])
                                                    . ' (' . htmlspecialchars($fertilizer['fertilizerAmount']) . 'g)</span>';
                                            }
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                </td>
                                <td data-label="Actions" class="actions-cell">
                                    <div class="action-group">
                                        <button class="details-btn"
                                            data-soil="<?php echo htmlspecialchars($nutrition['soilType']); ?>"
                                            data-moisture="<?php echo htmlspecialchars($nutrition['meanMoistureThreshold']); ?>"
                                            data-stage="<?php echo htmlspecialchars($nutrition['growthStage']); ?>"
                                            data-plants="<?php echo htmlspecialchars($nutrition['numberOfPlants']); ?>"
                                            data-n="<?php echo htmlspecialchars($nutrition['soilN']); ?>"
                                            data-p="<?php echo htmlspecialchars($nutrition['soilP']); ?>"
                                            data-k="<?php echo htmlspecialchars($nutrition['soilK']); ?>"
                                            data-ec="<?php echo htmlspecialchars($nutrition['soilEC']); ?>"
                                            data-ph="<?php echo htmlspecialchars($nutrition['soilPH']); ?>"
                                            data-liquid="<?php echo htmlspecialchars($nutrition['liquidVolume']); ?>"
                                            data-fertilizers='<?php echo json_encode($fertilizerData[$nutrition['nutritionID']] ?? []); ?>'><i class="fas fa-list"></i> Details</button>
                                        <button class="use-btn" data-id="<?php echo $nutrition['nutritionID'] ?>"><i class="fas fa-paper-plane"></i> Use</button>
                                        <button class="cancel-btn" disabled><i class="fas fa-ban"></i> Cancel</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </section>
        <?php endif; ?>

    <div id="modal" class="modal">
        <div class="modal-backdrop"></div>
        <div class="modal-box">
            <div class="modal-header">
                <h3>Nutrition set details</h3>
                <button id="close-btn" aria-label="Close">&times;</button>
            </div>
            <div id="modal-content"></div>
        </div>
    </div>
<script>
    SF.confirmRules.push({ sel: '.cancel-btn', danger: true, ok: 'Stop using set',
        title: 'Stop using this nutrition set?',
        body: 'The tanks stop mixing with this set. Pick another set and press Use when you are ready.' });
</script>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="../assets/js/nutrition_sets.js" defer></script>
</body>
</html>
