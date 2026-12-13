<?php
    require_once '../db.php';
    require_once '../includes/notification.php';
    session_start();

    // Fetch sensor data for testing
    $stmt = $conn->prepare('SELECT s.*, sen.sensorName, f.farmName 
                            FROM sensordata s 
                            JOIN sensorinfo sen 
                            ON s.SoilSensorID = sen.SoilSensorID 
                            JOIN farmlocation f 
                            ON s.locationID = f.locationID 
                            ORDER BY s.DateTime 
                            DESC LIMIT 1'
                            );
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $jsonFilePath = '../json/current_tank_levels.json'; 
    $tankResult = [];

    if (file_exists($jsonFilePath)) {
        $jsonContent = file_get_contents($jsonFilePath);
        $decodedData = json_decode($jsonContent, true); 
        
        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedData)) {
            foreach ($decodedData as $key => $tankEntry) {
                $tankResult[] = [
                    'liquidsensorID' => $tankEntry['tank'],
                    // The JSON doesn't contain a name, so we generate one dynamically (e.g., "Tank 1")
                    'liquidtankname' => 'Tank ' . $tankEntry['tank'], 
                    'currentliquidlevel' => $tankEntry['currentliquidlevel'],
                    // Set default liters to 0. Your test.js script will calculate and update this instantly.
                    'liters' => 0 
                ];
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#005840">
    <title>Hardware test bench · Smart Farming</title>
    <link rel="preload" href="../assets/fonts/poppins-latin-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="../assets/fonts/poppins-latin-700.woff2" as="font" type="font/woff2" crossorigin>
    <link href="../assets/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/theme.css?v=<?= @filemtime(__DIR__ . '/../assets/css/theme.css') ?>" rel="stylesheet">
    <link href="../assets/css/app.css?v=<?= @filemtime(__DIR__ . '/../assets/css/app.css') ?>" rel="stylesheet">
    <link href="../assets/css/test_page.css?v=<?= @filemtime(__DIR__ . '/../assets/css/test_page.css') ?>" rel="stylesheet">
    <script src="../assets/js/ui.js?v=<?= @filemtime(__DIR__ . '/../assets/js/ui.js') ?>"></script>
</head>
<body class="bench">
    <header class="bench-bar">
        <a href="../pages/dashboard.php" class="bench-brand">
            <span class="brand-mark"><i class="fas fa-seedling" aria-hidden="true"></i></span>
            <span class="wordmark" translate="no"><b>Smart</b> <em>Farming</em></span>
            <span class="bench-tag">Test bench</span>
        </a>
        <a href="../pages/dashboard.php" class="btn btn-sm bench-exit">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Back to dashboard
        </a>
    </header>

    <main class="bench-main">
        <div class="page-head">
            <div>
                <h1>Hardware test <em>bench.</em></h1>
                <p>Send single commands to the pumps, mixers and valves, and watch the readings update every 5 seconds.</p>
            </div>
        </div>

        <div class="bench-warning" role="note">
            <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
            <p><strong>These buttons drive the real hardware.</strong> Make sure the tanks and lines are ready before you press anything.</p>
        </div>

        <section class="bench-section tanks" aria-labelledby="tanksTitle">
            <h2 id="tanksTitle" class="bench-h2">Tank levels</h2>
            <div class="tank-container">
                <div class="tanks-list">
                    <?php foreach ($tankResult as $tank): ?>
                        <div class="tank-card" data-liquidsensor-id="<?= $tank['liquidsensorID'] ?? '' ?>">
                            <div class="tank-card-head">
                                <span class="tank-icon"><i class="fas fa-droplet" aria-hidden="true"></i></span>
                                <h1><?php echo htmlspecialchars($tank['liquidtankname'] ?? 'Unknown Tank'); ?></h1>
                            </div>
                            <h2 class="liquid-level" data-live><?php echo htmlspecialchars($tank['currentliquidlevel']); ?>cm | <?php echo htmlspecialchars($tank['liters']); ?>L</h2>
                            <p class="tank-note">Distance from the sensor to the liquid, and litres in the tank</p>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$tankResult): ?>
                        <p class="bench-empty">No tank readings yet. Levels appear here once the tank sensors report.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="bench-section card sensors" aria-labelledby="sensorTitle">
            <div class="card-head">
                <div>
                    <h2 id="sensorTitle" class="card-title sensors-table-header">Latest soil reading</h2>
                    <p class="card-sub">Most recent row from any field node</p>
                </div>
                <span class="bench-live"><span aria-hidden="true"></span>Refreshes every 5 s</span>
            </div>
            <div class="table-wrap sensors-container">
                <table class="data-table sensors-table">
                    <thead>
                        <tr>
                            <th scope="col">Sensor</th>
                            <th scope="col">Date &amp; time</th>
                            <th scope="col" class="num">N</th>
                            <th scope="col" class="num">P</th>
                            <th scope="col" class="num">K</th>
                            <th scope="col" class="num">EC</th>
                            <th scope="col" class="num">pH</th>
                            <th scope="col" class="num">Temp (°C)</th>
                            <th scope="col" class="num">Moisture (%)</th>
                        </tr>
                    </thead>
                    <tbody id="sensor-data-body">
                        <?php foreach ($result as $row): ?>
                            <tr>
                                <td>
                                    <div class="sensor-info">
                                        <strong><?php echo htmlspecialchars($row['sensorName']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($row['farmName'] ?? 'Unknown Location'); ?></small>
                                    </div>
                                </td>
                                <td><?php echo date('M j, Y g:i:s A', strtotime($row['DateTime'])); ?></td>
                                <td class="numeric-value"><?php echo $row['SoilN'] !== null ? htmlspecialchars($row['SoilN']) : '-'; ?></td>
                                <td class="numeric-value"><?php echo $row['SoilP'] !== null ? htmlspecialchars($row['SoilP']) : '-'; ?></td>
                                <td class="numeric-value"><?php echo $row['SoilK'] !== null ? htmlspecialchars($row['SoilK']) : '-'; ?></td>
                                <td class="numeric-value"><?php echo $row['SoilEC'] !== null ? htmlspecialchars($row['SoilEC']) : '-'; ?></td>
                                <td class="numeric-value"><?php echo $row['SoilPH'] !== null ? htmlspecialchars($row['SoilPH']) : '-'; ?></td>
                                <td class="numeric-value"><?php echo $row['SoilT'] !== null ? htmlspecialchars($row['SoilT']) : '-'; ?></td>
                                <td class="numeric-value"><?php echo $row['SoilMois'] !== null ? htmlspecialchars($row['SoilMois']) : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bench-section actuators" aria-label="Actuators">
            <div class="card act-card pump-motors">
                <div class="card-head actuator-header">
                    <div>
                        <h2 class="card-title"><i class="fas fa-arrows-rotate" aria-hidden="true"></i> Refill pumps</h2>
                        <p class="card-sub">Fill a tank from the water source</p>
                    </div>
                </div>
                <ul class="act-list">
                    <li class="button-group"><div><h3>Tank 1</h3><small>Pump motor 1</small></div>
                        <button class="btn btn-primary" id="pump-tank-1"><i class="fas fa-play" aria-hidden="true"></i> Run pump</button></li>
                    <li class="button-group"><div><h3>Tank 2</h3><small>Pump motor 2</small></div>
                        <button class="btn btn-primary" id="pump-tank-2"><i class="fas fa-play" aria-hidden="true"></i> Run pump</button></li>
                    <li class="button-group"><div><h3>Tank 3</h3><small>Pump motor 3</small></div>
                        <button class="btn btn-primary" id="pump-tank-3"><i class="fas fa-play" aria-hidden="true"></i> Run pump</button></li>
                </ul>
            </div>

            <div class="card act-card mixers">
                <div class="card-head actuator-header">
                    <div>
                        <h2 class="card-title"><i class="fas fa-fan" aria-hidden="true"></i> Mixers</h2>
                        <p class="card-sub">Stir the fertilizer mix in a tank</p>
                    </div>
                </div>
                <ul class="act-list">
                    <li class="button-group"><div><h3>Tank 2</h3><small>Mixer 2</small></div>
                        <button class="btn btn-secondary" id="mixer-tank-1"><i class="fas fa-fan" aria-hidden="true"></i> Run mixer</button></li>
                    <li class="button-group"><div><h3>Tank 3</h3><small>Mixer 3</small></div>
                        <button class="btn btn-secondary" id="mixer-tank-2"><i class="fas fa-fan" aria-hidden="true"></i> Run mixer</button></li>
                </ul>
            </div>

            <div class="card act-card solenoids">
                <div class="card-head actuator-header">
                    <div>
                        <h2 class="card-title"><i class="fas fa-faucet-drip" aria-hidden="true"></i> Solenoid valves</h2>
                        <p class="card-sub">Dispense a measured amount to the field</p>
                    </div>
                </div>
                <div class="liquid-amount-field form-group">
                    <label for="liquidAmount">Amount to dispense (mL)</label>
                    <input type="number" id="liquidAmount" name="liquidAmount" class="form-input" step="0.01" min="0" inputmode="decimal" placeholder="e.g. 500">
                    <small class="act-hint">Required before opening a valve</small>
                </div>
                <ul class="act-list">
                    <li class="button-group"><div><h3>Valve 1</h3><small>Tank 1 line</small></div>
                        <button class="btn btn-open" id="valve-1"><i class="fas fa-faucet-drip" aria-hidden="true"></i> Open valve</button></li>
                    <li class="button-group"><div><h3>Valve 2</h3><small>Tank 2 line</small></div>
                        <button class="btn btn-open" id="valve-2"><i class="fas fa-faucet-drip" aria-hidden="true"></i> Open valve</button></li>
                    <li class="button-group"><div><h3>Valve 3</h3><small>Tank 3 line</small></div>
                        <button class="btn btn-open" id="valve-3"><i class="fas fa-faucet-drip" aria-hidden="true"></i> Open valve</button></li>
                </ul>
            </div>
        </section>

        <p class="bench-foot">Pump and mixer commands queue for the ESP32. Valve commands go through the main automation API.</p>
    </main>
    <script src="test.js"></script>
</body>
</html>
