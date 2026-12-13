<?php /* intel_api.php poller — keep this script verbatim. Rendered inside the page body by includes/layout/shell_end.php */ ?>
    <script>
        let lastSensorDataID = null;
        let pollDelay = 5000; // Start with a 5-second delay

        function pollSensors() {
            fetch(`../api/intel_api.php?sensorDataID=${lastSensorDataID || ''}`)
                .then(res => res.json())
                .then(data => {
                    console.log("API Response:", data);
                    if (data.status === "no-change") {

                        // slow polling when nothing changes
                        pollDelay = 10000;

                    } else if (data.sensor && data.sensor.SensorDataID) {
                        lastSensorDataID = data.sensor.SensorDataID;
                        console.log("New ID:", lastSensorDataID);
                        pollDelay = 3000;
                    } else {
                        // Fallback if the API response is weird/unexpected
                        pollDelay = 10000; 
                    }

                    setTimeout(pollSensors, pollDelay);
                })
                .catch(err => {
                    console.error(err);
                    setTimeout(pollSensors, 15000);
                });
        }

        pollSensors();
    </script>
