<?php
session_start();
require_once '../db.php';


if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

$nutritionID = $_GET['nutritionID'] ?? '';
$plantName = '';
$nutritionData = [];
$fertilizerData = [];
$plantID = $_GET['plantID'] ?? '';

// Validate nutritionID and get plant info
if (!$nutritionID) {
    header('Location: plants.php');
    exit;
}

$stmt = $conn->prepare('SELECT p.plantName, p.plantVariety FROM plantinfo p JOIN plantnutrionneed n ON p.plantID = n.plantID WHERE n.nutritionID = ? AND p.userID = ?');
$stmt->bind_param('ii', $nutritionID, $_SESSION['userID']);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header('Location: plants.php');
    exit;
}
$plant = $result->fetch_assoc();
$plantName = $plant['plantName'];
$plantVariety = $plant['plantVariety'];
$stmt->close();

// Get nutrition data for this plant
$stmt = $conn->prepare('SELECT * FROM plantnutrionneed WHERE nutritionID = ? AND userID = ? ORDER BY nutritionSetName');
$stmt->bind_param('ii', $nutritionID, $_SESSION['userID']);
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
}
?>

<?php
// Display labels only (stored values are unchanged)
$stageLabels = ['vegetative' => 'Vegetative', 'lateVegetative' => 'Late vegetative', 'floweringToFruiting' => 'Flowering to fruiting', 'harvesting' => 'Harvesting'];
$soilLabels  = ['sandyClayLoam' => 'Sandy clay loam', 'loam' => 'Loam', 'sandyClay' => 'Sandy clay', 'siltLoam' => 'Silt loam', 'silt' => 'Silt', 'clayLoam' => 'Clay loam', 'siltyClayLoam' => 'Silty clay loam'];

$pageTitle   = 'Deployed nutrition';
$pageCss     = ['view_nutrition.css'];
$activeNav   = 'tanks';
$pageContext = 'Deployed nutrition';
$breadcrumb  = ['Nutrients & tanks' => 'dashboard.php#tanks'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="page-head">
            <div>
                <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <h1>Deployed nutrition</h1>
                <p>The nutrition set your deployed sensor is working with.</p>
            </div>
            <div class="page-actions plant-info">
                <span class="context-chip"><i class="fas fa-seedling"></i> <?php echo htmlspecialchars($plantName); ?></span>
                <span class="context-chip chip-soil"><i class="fas fa-dna"></i> <?php echo htmlspecialchars($plantVariety); ?></span>
            </div>
        </div>

        <?php if (empty($nutritionData)): ?>
            <section class="card">
                <div class="empty-state">
                    <div class="icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>No nutrition data</h3>
                    <p>This plant has no nutrition set yet. Add one so the system knows what it needs.</p>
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
                        $nutritionSetStages = '';
                        foreach ($nutritionData as $nutrition):
                            if ($nutritionSetStages !== $nutrition['nutritionSetName']):
                                $nutritionSetStages = $nutrition['nutritionSetName'];
                        ?>
                            <tr class="nutrition-set-name">
                                <td colspan="7">
                                    <i class="fas fa-layer-group set-icon"></i> <?php echo htmlspecialchars($nutrition['nutritionSetName']); ?>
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
