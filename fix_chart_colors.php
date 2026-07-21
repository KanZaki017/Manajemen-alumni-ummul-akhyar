<?php
$file = 'resources/views/dashboard.blade.php';
$content = file_get_contents($file);

// Fix the un-replaced backgroundColor in the JS event
$content = str_replace(
    "dataset.backgroundColor = '#3291DF';",
    "dataset.backgroundColor = '#091e99';",
    $content
);

// To be absolutely sure, let's fix any remaining '#3291DF' to '#091e99'
$content = str_replace("'#3291DF'", "'#091e99'", $content);

// And any remaining '#C8E1F1' to '#b71c1c' (if that was the intended pie chart secondary color)
$content = str_replace("'#C8E1F1'", "'#b71c1c'", $content);

// And the CSS variables if they aren't correct
$content = preg_replace('/--pie-male:\s*#[a-fA-F0-9]+;/', '--pie-male: #091e99;', $content);
$content = preg_replace('/--pie-female:\s*#[a-fA-F0-9]+;/', '--pie-female: #b71c1c;', $content);

file_put_contents($file, $content);
echo "Final cleanup of colors done.\n";
?>
