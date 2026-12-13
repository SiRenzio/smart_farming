<?php
session_start();
require_once '../db.php';


if (!isset($_SESSION['userID'])) {
    header('Location: login.php');
    exit;
}

$tankID = $_GET['tankID'] ?? '';

// -----------------------------------------

$getTanlkSql = "SELECT * FROM liquidsensorinfo WHERE liquidsensorID = ?";
$stmtTank = $conn->prepare($getTanlkSql);
$stmtTank->bind_param("i", $tankID);
$stmtTank->execute();
$tankResult = $stmtTank->get_result();
if ($tankResult->num_rows === 0) {
    echo "Invalid Tank ID.";
    exit;
}
$stmtTank->close();

$tankName = $tankResult->fetch_assoc()['liquidtankname'];

// --- Check eligibility for Cancel Mixing Button ---
$canCancelMixing = false;
if ($tankID == 2 || $tankID == 3) {
    // Fetch the absolute latest status for this specific tank
    $checkStatusSql = "SELECT wateringstatus, wateringFlag FROM tankpumpevent WHERE liquidsensorID = ? ORDER BY dateandtime DESC LIMIT 1";
    $stmtCheck = $conn->prepare($checkStatusSql);
    $stmtCheck->bind_param("i", $tankID);
    $stmtCheck->execute();
    $checkRes = $stmtCheck->get_result();
    
    if ($checkRow = $checkRes->fetch_assoc()) {
        // Enable only if both wateringstatus and wateringFlag are strictly 0
        if ($checkRow['wateringstatus'] === 0 && $checkRow['wateringFlag'] === 0) {
            $canCancelMixing = true;
        }
    }
    $stmtCheck->close();
}
// --------------------------------------------------

// Pagination
$limit = 15;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Filters
$filterDateFrom = $_GET['dateFrom'] ?? '';
$filterDateTo = $_GET['dateTo'] ?? '';
$filterEvent = $_GET['event'] ?? '';

$whereSQL = " WHERE liquidsensorID = ?";
$params = [$tankID];
$types = "i";

if($filterEvent !== '') {
    if ($filterEvent === 'NULL') {
        $whereSQL .= " AND wateringstatus IS NULL";
    } else {
        $whereSQL .= " AND wateringstatus = ?";
        $params[] = $filterEvent;
        $types .= "s";
    }
}

if (!empty($filterDateFrom)) {
    $whereSQL .= " AND dateandtime >= ?";
    $params[] = str_replace('T', ' ', $filterDateFrom); 
    $types .= "s";
}

if (!empty($filterDateTo)) {
    $whereSQL .= " AND dateandtime <= ?";
    $params[] = str_replace('T', ' ', $filterDateTo);
    $types .= "s";
}

// pagination count
$countSql = "SELECT COUNT(*) AS total FROM tankpumpevent" . $whereSQL;
$stmtCount = $conn->prepare($countSql);
$stmtCount->bind_param($types, ...$params);
$stmtCount->execute();
$countResult = $stmtCount->get_result();
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
$stmtCount->close();

// fetching data
$dataSql = "SELECT * FROM tankpumpevent $whereSQL ORDER BY dateandtime DESC LIMIT ? OFFSET ?";

$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($dataSql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
$stmt->close();

$diameter = 0.48;
$radius = $diameter / 2; // 0.24m
$tankHeightM = 0.90;

foreach ($data as $key => $tank) {
    if ($tank['waterlevel'] !== null) {
        $emptySpace = $tank['waterlevel'] / 100;
        $liquidHeightMeters = $tankHeightM - $emptySpace;

        if ($liquidHeightMeters < 0) {
            $liquidHeightMeters = 0;
        }
        
        $volume = pi() * pow($radius, 2) * $liquidHeightMeters;
        $currentLiters = $volume * 1000;

        $data[$key]['liters'] = round($currentLiters);
    } else {
        $data[$key]['liters'] = 0;
    }
}

//fetch tank name
$tankNameSql = "SELECT liquidtankname FROM liquidsensorinfo WHERE liquidsensorID = ?";
$stmtTankName = $conn->prepare($tankNameSql);
$stmtTankName->bind_param("i", $tankID);
$stmtTankName->execute();
$tankNameResult = $stmtTankName->get_result();
$tankName = $tankNameResult->fetch_assoc()['liquidtankname'] ?? 'Unknown Tank';
$stmtTankName->close();

//check status
$tankStatusSQL = "SELECT 1 FROM tankpumpevent WHERE isActive = 1";
$stmtTankStatus = $conn->prepare($tankStatusSQL);
$stmtTankStatus->execute();
$tankStatusResult = $stmtTankStatus->get_result();

// Status logic with icons
$currentStatus = '<i class="fas fa-check-circle"></i> System Ready';
$statusClass = 'status-ready';

if ($tankStatusResult->num_rows > 0) {
    $currentStatus = '<i class="fas fa-pause-circle"></i> System Busy';
    $statusClass = 'status-holding';
}

function getFilterParams($excludePage = true) {
    $params = $_GET;
    if ($excludePage) unset($params['page']);
    // Remove the status parameter from pagination links so the alert doesn't persist across page navigation
    unset($params['status']);
    return http_build_query($params);
}
?>

<?php
$pageTitle   = $tankName;
$pageCss     = ['view_tank_data.css'];
$activeNav   = 'tanks';
$pageContext = $tankName;
$breadcrumb  = ['Nutrients & tanks' => 'dashboard.php#tanks'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <div class="page-head">
            <div>
                <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <h1><?php echo htmlspecialchars($tankName); ?></h1>
                <p>Pump and level history for this tank. The list refreshes on its own while you're on page 1.</p>
            </div>
            <div class="page-actions">
                <a href="failsafe.php" class="btn"><i class="fas fa-sliders"></i> Tank settings</a>
            </div>
        </div>

        <section class="card card-pad status-card">
            <div class="status-bar-wrapper" id="tank-status-container">
                <span class="status-label">System status</span>
                <span class="indicator <?php echo $statusClass; ?>">
                    <?php echo $currentStatus; ?>
                </span>
            </div>

            <?php if ($tankID == 2 || $tankID == 3): ?>
            <div class="center-wrapper" id="cancel-mixing-wrapper">
                <div class="nav-links">
                    <button type="button"
                            id="cancelBtn"
                            data-tankid="<?php echo htmlspecialchars($tankID); ?>"
                            class="btn-cancel"
                            <?php echo $canCancelMixing ? '' : 'disabled'; ?>
                            title="<?php echo $canCancelMixing ? 'Cancel Mixing Process' : 'Disabled: System is not in the correct state to cancel'; ?>"
                            style="background-color: <?php echo $canCancelMixing ? '#B3261E' : '#bdc3c7'; ?>;
                                cursor: <?php echo $canCancelMixing ? 'pointer' : 'not-allowed'; ?>;">
                        <i class="fas fa-ban"></i> Cancel mixing
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </section>

        <section class="card card-pad filter-card" aria-label="Filters">
            <form method="GET" action="" id="filter-form">
                <input type="hidden" name="tankID" value="<?php echo htmlspecialchars($tankID); ?>">

                <div class="filters-container">
                    <div class="filter">
                        <label for="event"><i class="fa fa-filter"></i> Event</label>
                        <select id="event" name="event" onchange="applyFilters()">
                            <option value="" <?php echo $filterEvent === '' ? 'selected' : ''; ?>>All events</option>
                            <option value="1" <?php echo $filterEvent === '1' ? 'selected' : ''; ?>>Pumped</option>
                            <option value="0" <?php echo $filterEvent === '0' ? 'selected' : ''; ?>>Hold Watering</option>
                            <option value="NULL" <?php echo $filterEvent === 'NULL' ? 'selected' : ''; ?>>Able Watering</option>
                        </select>
                    </div>

                    <div class="filter">
                        <label for="dateFrom"><i class="fa fa-calendar"></i> From</label>
                        <input type="datetime-local" name="dateFrom" id="dateFrom"
                               value="<?php echo htmlspecialchars($filterDateFrom); ?>"
                               onchange="applyFilters()">
                    </div>

                    <div class="filter">
                        <label for="dateTo"><i class="fa fa-calendar"></i> To</label>
                        <input type="datetime-local" name="dateTo" id="dateTo"
                               value="<?php echo htmlspecialchars($filterDateTo); ?>"
                               onchange="applyFilters()">
                    </div>

                    <div class="filter">
                        <a href="?tankID=<?php echo htmlspecialchars($tankID); ?>" class="btn btn-clear">
                            <i class="fa-solid fa-rotate-left"></i> Clear filters
                        </a>
                    </div>
                </div>
            </form>
        </section>

        <section class="card events-card">
            <div id="data-wrapper">
                <?php if (empty($data)): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-water"></i></div>
                    <h3>No tank events found</h3>
                    <?php if(!empty($filterDateFrom) || !empty($filterDateTo)): ?>
                        <p>Nothing matches these dates. <a href="?tankID=<?php echo htmlspecialchars($tankID); ?>" class="clear-empty-link">Clear filters</a></p>
                    <?php else: ?>
                        <p>Events appear here when the tank pumps, holds or refills.</p>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                    <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-calendar"></i> Date &amp; time</th>
                                <th><i class="fas fa-faucet-drip"></i> Watering status</th>
                                <th><i class="fas fa-flag"></i> Tank level flag</th>
                                <th><i class="fas fa-droplet"></i> Amount watered</th>
                                <th><i class="fas fa-water"></i> Water in tank</th>
                            </tr>
                        </thead>
                        <tbody id="tank-data-body">
                            <?php foreach ($data as $row):
                                // Preparing the strings for the mobile dropdown header
                                $statusText = ($row['wateringstatus'] === 1) ? 'Pumped' : ($row['wateringstatus'] === 0 ? 'Hold Watering' : 'Able Watering');
                                $dateText = date('M j, Y g:i A', strtotime($row['dateandtime']));
                                $flagText = ($row['wateringFlag'] === 1) ? 'Low' : ($row['wateringFlag'] === 0 ? 'Full' : 'Idle');
                                $statusPill = ($row['wateringstatus'] === 1) ? 'pill-info' : ($row['wateringstatus'] === 0 ? 'pill-warn' : 'pill-ok');
                                $flagPill = ($row['wateringFlag'] === 1) ? 'pill-danger' : ($row['wateringFlag'] === 0 ? 'pill-ok' : 'pill-muted');
                            ?>
                                <tr data-row-id="<?php echo strtotime($row['dateandtime']); ?>">
                                    <td class="first-col">
                                        <div class="mobile-accordion-header" onclick="this.closest('tr').classList.toggle('expanded')">
                                            <span class="mobile-title">
                                                <span class="pill <?php echo $statusPill; ?>"><?php echo htmlspecialchars($statusText); ?></span>
                                                <span class="mobile-date"><?php echo $dateText; ?></span>
                                            </span>
                                            <i class="fas fa-chevron-down chevron-icon"></i>
                                        </div>

                                        <div class="td-content" data-label="Date & Time">
                                            <?php echo $dateText; ?>
                                        </div>
                                    </td>
                                    <td class="numeric-value" data-label="Watering Status"><span class="pill <?php echo $statusPill; ?>"><?php echo $statusText; ?></span></td>
                                    <td class="numeric-value" data-label="Tank Level Flag"><span class="pill <?php echo $flagPill; ?>"><?php echo $flagText; ?></span></td>
                                    <td class="numeric-value" data-label="Amount Watered"><?php echo $row['wateringvolume'] !== null ? htmlspecialchars($row['wateringvolume']) . ' mL' : '-'; ?></td>
                                    <td class="numeric-value" data-label="Water in Tank"><?php echo ($row['waterlevel'] === 0) ? '0' : ($row['liters'] !== null ? $row['liters'] . ' Liters' : '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="card-pad pager">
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
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>
<script>
    SF.confirmRules.push({ sel: '#cancelBtn', danger: true, ok: 'Cancel mixing',
        title: 'Cancel the current mix?',
        body: 'The mixer stops and this batch is not sent to the plants. You can start a new mix afterwards.' });
</script>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="../assets/js/view_tank_data.js" defer></script>
</body>
</html>
