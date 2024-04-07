<?php
// 强制结束所有名为 python.exe 的进程
exec('taskkill /IM python.exe /F', $output, $returnVar);

// 检查命令执行的返回值
if ($returnVar === 0) {
    echo "All Python processes have been terminated successfully.";
} else {
    echo "Failed to terminate Python processes.";
}
?>
