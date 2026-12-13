<?php
    session_start();

    // Define the path to the JSON file
    $jsonFile = '../json/settings.json';

    // Default settings
    $settings = [
        'wateringTime' => 120,
        'backOffTime' => 120,
        'mixingTime' => 120
    ];

    $successMessage = false;

    // Load existing settings if the file exists
    if (file_exists($jsonFile)) {
        $jsonData = file_get_contents($jsonFile);
        $decodedData = json_decode($jsonData, true);
        if (is_array($decodedData)) {
            // Merge existing data with defaults in case some keys are missing
            $settings = array_merge($settings, $decodedData);
        }
    }

    // Handle form submissions
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Check which form was submitted and update the specific value
        if (isset($_POST['wateringTime'])) {
            $settings['wateringTime'] = (float)$_POST['wateringTime'] * 60000;
        }
        if (isset($_POST['backOffTime'])) {
            $settings['backOffTime'] = (float)$_POST['backOffTime'] * 60000;
        }
        if (isset($_POST['mixingTime'])) {
            $settings['mixingTime'] = (float)$_POST['mixingTime'] * 1000;
        }

        // Save to JSON and trigger the success message
        if (file_put_contents($jsonFile, json_encode($settings, JSON_PRETTY_PRINT))) {
            $successMessage = true; 
        }
    }
?>

<?php
$pageTitle   = 'Failsafe & timers';
$pageCss     = ['failsafe.css'];
$activeNav   = 'settings';
$pageContext = 'Failsafe & timers';
$breadcrumb  = ['System' => 'failsafe.php'];
include '../includes/layout/head.php';
include '../includes/layout/shell_start.php';
?>
        <?php if ($successMessage): ?>
            <div id="successToast" class="success-toast" role="status">
                <i class="fas fa-check-circle"></i>
                <span>Settings saved.</span>
            </div>

            <script>
                setTimeout(() => {
                    const toast = document.getElementById('successToast');
                    if(toast) {
                        toast.style.opacity = '0';
                        setTimeout(() => toast.remove(), 500); // Wait for fade transition
                    }
                }, 3000);
            </script>
        <?php endif; ?>

        <div class="page-head">
            <div>
                <h1>Failsafe &amp; timers</h1>
                <p>Safety timers for watering, resting and mixing. Change a value, then press Save on that card.</p>
            </div>
        </div>

        <div class="failsafe-grid">
            <section class="failsafe-card card card-pad">
                <div class="card-header">
                    <div class="card-icon tone-water">
                        <i class="fas fa-faucet-drip"></i>
                    </div>
                    <div class="card-title">
                        <h3>Watering time-out</h3>
                        <p>Stops the pump if watering runs longer than this.</p>
                    </div>
                </div>
                <div class="card-content">
                    <form action="" method="POST" class="failsafe-form">
                        <label for="wateringTime">Maximum watering time</label>
                        <div class="unit-input">
                            <input type="number" id="wateringTime" name="wateringTime" min="1" value="<?php echo htmlspecialchars($settings['wateringTime']) / 60000; ?>" step="any" required>
                            <span class="unit">minutes</span>
                        </div>
                        <button type="submit" class="btn btn-primary" id="wateringTimeBtn" disabled>Save</button>
                    </form>
                </div>
            </section>

            <section class="failsafe-card card card-pad">
                <div class="card-header">
                    <div class="card-icon tone-leaf">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="card-title">
                        <h3>Rest after watering</h3>
                        <p>How long the system waits before it can water again.</p>
                    </div>
                </div>
                <div class="card-content">
                    <form action="" method="POST" class="failsafe-form">
                        <label for="backOffTime">Back-off time</label>
                        <div class="unit-input">
                            <input type="number" id="backOffTime" name="backOffTime" min="1" value="<?php echo htmlspecialchars($settings['backOffTime']) / 60000; ?>" step="any" required>
                            <span class="unit">minutes</span>
                        </div>
                        <button type="submit" class="btn btn-primary" id="backOffTimeBtn" disabled>Save</button>
                    </form>
                </div>
            </section>

            <section class="failsafe-card card card-pad">
                <div class="card-header">
                    <div class="card-icon tone-soil">
                        <i class="fas fa-blender"></i>
                    </div>
                    <div class="card-title">
                        <h3>Mixer duration</h3>
                        <p>How long the mixer stirs the fertilizer solution.</p>
                    </div>
                </div>
                <div class="card-content">
                    <form action="" method="POST" class="failsafe-form">
                        <label for="mixingTime">Mixing time</label>
                        <div class="unit-input">
                            <input type="number" id="mixingTime" name="mixingTime" min="5" value="<?php echo htmlspecialchars($settings['mixingTime']) / 1000; ?>" step="any" required>
                            <span class="unit">seconds</span>
                        </div>
                        <button type="submit" class="btn btn-primary" id="mixingTimeBtn" disabled>Save</button>
                    </form>
                </div>
            </section>
        </div>

        <section class="card card-pad danger-zone">
            <div>
                <h2>Reset the active tank</h2>
                <p>Use this if the tank system is stuck on one tank and won't move to the next step.</p>
            </div>
            <button class="resetBtn btn-danger" id="resetBtn"><i class="fas fa-redo"></i> Reset active tank</button>
        </section>
<script>
    SF.confirmRules.push(
        { sel: '.failsafe-form', event: 'submit', ok: 'Save change',
          title: 'Change this safety timer?',
          body: function (f) { var i = f.querySelector('input[type="number"]'); var l = f.querySelector('label'); return (l ? l.textContent.trim() : 'This timer') + ' will be set to ' + (i ? i.value : '') + '. The tank controller uses the new value from its next cycle.'; } },
        { sel: '#resetBtn', danger: true, ok: 'Reset active tank',
          title: 'Reset the active tank?',
          body: 'The system will stop the current step and release the tank it is stuck on. Only do this if the tanks have stopped moving to the next step.' }
    );
</script>
<?php include '../includes/layout/shell_end.php'; ?>
    <script src="../assets/js/failsafe.js"></script>
</body>
</html>
