<?php
session_start();
require_once '../db.php';


if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

// Fetch all plants
$plants = [];
$stmt = $conn->prepare('SELECT plantID, plantName, plantVariety FROM plantinfo WHERE userID = ? ORDER BY plantName');
$stmt->bind_param('i', $_SESSION['userID']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $plants[] = $row;
}
$stmt->close();
?>

<?php
$pageTitle   = 'My plants';
$pageCss     = ['plants.css'];
$activeNav   = 'plants';
$pageContext = 'My plants';
$breadcrumb  = ['Crops' => 'plants.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="page-head">
            <div>
                <h1>My plants</h1>
                <p>Each plant has nutrition sets that tell the system what to feed it at every growth stage.</p>
            </div>
            <div class="page-actions">
                <button type="button" class="btn btn-primary" data-open="addPlantDialog"><i class="fas fa-plus"></i> Add a plant</button>
            </div>
        </div>

        <?php if (empty($plants)): ?>
            <section class="card">
                <div class="empty-state">
                    <div class="icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3>No plants yet</h3>
                    <p>Add the first crop you're growing, then give it a nutrition set.</p>
                    <button type="button" class="btn btn-primary" data-open="addPlantDialog">
                        <i class="fas fa-plus"></i> Add your first plant
                    </button>
                </div>
            </section>
        <?php else: ?>
            <div class="plants-grid">
                <?php foreach ($plants as $plant): ?>
                    <article class="plant-card card">
                        <div class="plant-header">
                            <div class="plant-icon">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <div class="plant-info">
                                <h3><?php echo htmlspecialchars($plant['plantName']); ?></h3>
                                <?php if ($plant['plantVariety']): ?>
                                    <div class="plant-variety"><?php echo htmlspecialchars($plant['plantVariety']); ?></div>
                                <?php else: ?>
                                    <div class="plant-variety is-empty">No variety set</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="plant-actions">
                            <a href="view_nutrition.php?plantID=<?php echo $plant['plantID']; ?>" class="action-btn">
                                <i class="fas fa-eye"></i> Nutrition sets
                            </a>
                            <a href="add_nutrition.php?plantID=<?php echo $plant['plantID']; ?>" class="action-btn btn-primary">
                                <i class="fas fa-plus"></i> Add set
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Add a plant: saves through add_plant.php (posted by plants-add-modal.js; plain POST without JS) -->
        <dialog id="addPlantDialog" class="sf-dialog" aria-labelledby="addPlantTitle" aria-describedby="addPlantLead">
            <form method="post" action="add_plant.php" id="addPlantForm" class="sf-dialog-box">
                <div class="sf-dialog-head">
                    <div>
                        <h2 id="addPlantTitle">Add a <em>plant.</em></h2>
                        <p id="addPlantLead">Add the crop you're growing. Next you'll set its nutrition needs.</p>
                    </div>
                    <button type="button" class="sf-dialog-close" data-close aria-label="Close"><i class="fas fa-xmark"></i></button>
                </div>

                <div class="sf-dialog-body">
                    <div class="error-message sf-dialog-error" role="alert" hidden></div>

                    <div class="form-group">
                        <label for="plantName">Plant name <span class="required">*</span></label>
                        <input type="text" id="plantName" name="plantName" class="form-input"
                               placeholder="e.g. Tomato, Corn, Rice" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="plantVariety">Variety <span class="optional">(optional)</span></label>
                        <input type="text" id="plantVariety" name="plantVariety" class="form-input"
                               placeholder="e.g. Beefsteak, Sweet corn" autocomplete="off">
                    </div>
                </div>

                <div class="sf-dialog-foot">
                    <button type="button" class="btn" data-close>Cancel</button>
                    <button type="submit" class="submit-btn"><i class="fas fa-check"></i> Save plant</button>
                </div>
            </form>
        </dialog>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="<?= sf_asset('js/add_plant.js') ?>"></script>
    <script src="<?= sf_asset('js/plants-add-modal.js') ?>"></script>
</body>
</html>
