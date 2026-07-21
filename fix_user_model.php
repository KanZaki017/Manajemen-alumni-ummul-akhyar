<?php
$content = file_get_contents('app/Models/User.php');
$search = <<<PHP
    protected \$fillable = [
        'nama',
        'username',
        'password',
        'role',
    ];
PHP;
$replace = <<<PHP
    protected \$fillable = [
        'nama',
        'username',
        'password',
        'role',
        'jabatan',
        'foto_profil',
    ];
PHP;
$content = str_replace($search, $replace, $content);
file_put_contents('app/Models/User.php', $content);
echo "User model updated.";
?>
