<?php
$filterContent = file_get_contents('resources/views/layouts/partials/filter-bar.blade.php');
$filterContent = str_replace("route('alumni.export',", "route('alumni.export-excel',", $filterContent);
file_put_contents('resources/views/layouts/partials/filter-bar.blade.php', $filterContent);
echo "Fixed route name.\n";
?>
