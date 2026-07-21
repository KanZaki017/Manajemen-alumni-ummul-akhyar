<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// Remove _closeAllKebabs and toggleKebab functions entirely
$content = preg_replace('/function _closeAllKebabs\(exceptId\) \{[\s\S]*?\}/', '', $content);
$content = preg_replace('/function toggleKebab\(id, e\) \{[\s\S]*?\}/', '', $content);

// Remove event listeners calling _closeAllKebabs
$content = preg_replace('/document\.addEventListener\(\'click\', function\(e\) \{[\s\S]*?\}\);/', '', $content);
$content = preg_replace('/document\.querySelector\(\'\.card-list-container\'\)\?\.addEventListener\(\'scroll\', \(\) => \{[\s\S]*?\}\);/', '', $content);

// Remove staggered table row animation logic
$content = preg_replace('/\/\* - STAGGERED TABLE ROW ANIMATION[\s\S]*?\}\);/', '', $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Cleanup Done";
?>
