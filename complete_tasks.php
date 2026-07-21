<?php
$task = 'C:\Users\Asus\.gemini\antigravity\brain\41cf4f0b-51f2-4641-8786-cae099a9bc49\task.md';
$c = file_get_contents($task);
$c = str_replace('[ ]', '[x]', $c);
$c = str_replace('[/]', '[x]', $c);
file_put_contents($task, $c);
echo "Tasks marked completed.\n";
?>
