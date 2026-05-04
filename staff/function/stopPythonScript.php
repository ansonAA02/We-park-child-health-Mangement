<?php
// Assuming you have the process ID stored somewhere when you start your Python script
$pid = file_get_contents('scan_devices.py'); // Ensure you have the correct path and filename where PID is stored

if ($pid) {
    exec("kill $pid"); // Use kill command to stop the Python process
    echo 'Python script stopped successfully.';
} else {
    echo 'No running Python script found.';
}
?>
