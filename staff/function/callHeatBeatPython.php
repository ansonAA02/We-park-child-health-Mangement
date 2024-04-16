<?php
// executePython.php
$pythonScriptPath = 'heartBeat.py';
$pythonExePath = 'python.exe';
$command = "\"$pythonExePath\" \"$pythonScriptPath\"";

$output = shell_exec($command);

if ($output === null) {
    echo json_encode(["error" => "Error executing command: $command"]);
} else {
    echo json_encode(["output" => htmlspecialchars($output)]);
}
?>
