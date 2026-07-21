<?php
$file = 'resources/views/dashboard.blade.php';
$content = file_get_contents($file);

// 1. CSS Variables
$content = preg_replace('/--pie-male:\s*#091e99;/i', '--pie-male: #8A97CC;', $content);
$content = preg_replace('/--pie-female:\s*#b71c1c;/i', '--pie-female: #D99A9E;', $content);

// 2. Pie chart backgroundColor
$content = str_replace(
    "backgroundColor: hasPieData ? ['#091e99', '#b71c1c'] : ['#e5e7eb', '#e5e7eb']",
    "backgroundColor: hasPieData ? ['#8A97CC', '#D99A9E'] : ['#e5e7eb', '#e5e7eb']",
    $content
);

// 3. Bar chart backgroundColor
$content = str_replace(
    "backgroundColor: '#091e99',",
    "backgroundColor: '#8A97CC',",
    $content
);

// 4. Bar chart hoverBackgroundColor
$content = str_replace(
    "hoverBackgroundColor: '#b71c1c',",
    "hoverBackgroundColor: '#E8C766',",
    $content
);

// 5. Bar chart onHover logic
$content = str_replace(
    "i === index ? '#b71c1c' : 'rgba(9, 30, 153, 0.7)'",
    "i === index ? '#E8C766' : 'rgba(138, 151, 204, 0.7)'",
    $content
);

$content = str_replace(
    "dataset.backgroundColor = '#091e99';",
    "dataset.backgroundColor = '#8A97CC';",
    $content
);

file_put_contents($file, $content);
echo "Dashboard chart colors updated to pastel shades.\n";
?>
