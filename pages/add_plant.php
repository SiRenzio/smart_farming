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
    $plantName = trim($_POST['plantName'] ?? '');
    $plantVariety = trim($_POST['plantVariety'] ?? '');

    // Validate
    if (!$plantName) {
        $errors[] = 'Plant name is required.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO plantinfo (userID, plantName, plantVariety) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $_SESSION['userID'], $plantName, $plantVariety);
        if ($stmt->execute()) {
            $plantID = $conn->insert_id; // Get the auto-generated ID
            $success = 'Plant added successfully! <a href="add_nutrition.php?plantID=' . $plantID . '">Add nutrition needs</a> or <a href="plants.php">view all plants</a>.';
        } else {
            $errors[] = 'Failed to add plant. Please try again.';
        }
        $stmt->close();
    }
}
?>

<?php
$pageTitle   = 'Add a plant';
$pageCss     = ['add_plant.css'];
$activeNav   = 'add_plant';
$pageContext = 'Add a plant';
$breadcrumb  = ['Crops' => 'plants.php', 'My plants' => 'plants.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="form-page">
            <div class="page-head">
                <div>
                    <a href="plants.php" class="back-link"><i class="fas fa-arrow-left"></i> My plants</a>
                    <h1>Add a plant</h1>
                    <p>Add the crop you're growing. Next you'll set its nutrition needs.</p>
                </div>
            </div>

            <section class="card card-pad form-card">
                <?php if ($errors): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div><?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> <div><?php echo $success; ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" action="add_plant.php" id="addPlantForm">
                    <div class="form-group">
                        <label for="plantName">Plant name <span class="required">*</span></label>
                        <input type="text"
                               id="plantName"
                               name="plantName"
                               class="form-input"
                               placeholder="e.g. Tomato, Corn, Rice"
                               required
                               value="<?php echo htmlspecialchars($_POST['plantName'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="plantVariety">Variety <span class="optional">(optional)</span></label>
                        <input type="text"
                               id="plantVariety"
                               name="plantVariety"
                               class="form-input"
                               placeholder="e.g. Beefsteak, Sweet corn"
                               value="<?php echo htmlspecialchars($_POST['plantVariety'] ?? ''); ?>">
                    </div>

                    <div class="form-actions">
                        <a href="plants.php" class="btn">Cancel</a>
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-check"></i> Save plant
                        </button>
                    </div>
                </form>
            </section>
        </div>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="../assets/js/jquery-1.9.1.min.js"></script>
    <script src="../assets/js/add_plant.js"></script>
</body>
</html>
