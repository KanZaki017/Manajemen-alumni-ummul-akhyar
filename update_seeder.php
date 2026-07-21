<?php
// Update DatabaseSeeder
$seederContent = file_get_contents('database/seeders/DatabaseSeeder.php');
$seederContent = str_replace("'role' => 'admin',", "'role' => 'super_admin',", $seederContent);
file_put_contents('database/seeders/DatabaseSeeder.php', $seederContent);
echo "Seeder updated.\n";
?>
