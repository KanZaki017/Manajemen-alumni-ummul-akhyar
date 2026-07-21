<?php
$file = 'resources/views/dashboard.blade.php';
$content = file_get_contents($file);

// Replace pie chart colors
$content = str_replace(
    "backgroundColor: hasPieData ? ['#3291DF', '#C8E1F1'] : ['#e5e7eb', '#e5e7eb'],",
    "backgroundColor: hasPieData ? ['#091e99', '#b71c1c'] : ['#e5e7eb', '#e5e7eb'],",
    $content
);

// Replace pie chart legend custom html
$content = str_replace(
    '<span style="display:inline-block; width:12px; height:12px; background:#C8E1F1; margin-right:8px;"></span> Alumni Perempuan',
    '<span style="display:inline-block; width:12px; height:12px; background:#b71c1c; margin-right:8px;"></span> Alumni Perempuan',
    $content
);

$content = str_replace(
    '<span style="display:inline-block; width:12px; height:12px; background:#3291DF; margin-right:8px;"></span> Alumni Laki-laki',
    '<span style="display:inline-block; width:12px; height:12px; background:#091e99; margin-right:8px;"></span> Alumni Laki-laki',
    $content
);


// Replace bar chart colors
$content = str_replace(
    "backgroundColor: '#3291DF',",
    "backgroundColor: '#091e99',",
    $content
);

$content = str_replace(
    "hoverBackgroundColor: '#60a5fa',",
    "hoverBackgroundColor: '#b71c1c',",
    $content
);

// Replace bar chart JS hover effect
$content = str_replace(
    "i === index ? '#60a5fa' : 'rgba(50, 145, 223, 0.7)'",
    "i === index ? '#b71c1c' : 'rgba(9, 30, 153, 0.7)'",
    $content
);

file_put_contents($file, $content);
echo "Chart colors updated.\n";
?>
