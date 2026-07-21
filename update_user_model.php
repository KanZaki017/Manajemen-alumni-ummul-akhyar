<?php
$content = file_get_contents('app/Models/User.php');

$isAdminFunc = <<<PHP
    public function isAdmin(): bool
    {
        return in_array(strtolower(trim((string) \$this->role)), ['admin', 'administrator', 'super_admin', 'superadmin'], true);
    }

    /**
     * Check if the user has a super admin role.
     */
    public function isSuperAdmin(): bool
    {
        return in_array(strtolower(trim((string) \$this->role)), ['super_admin', 'superadmin'], true);
    }
PHP;

$content = preg_replace('/public function isAdmin\(\): bool\s*\{\s*return in_array\([^;]+;\s*\}/', $isAdminFunc, $content);
file_put_contents('app/Models/User.php', $content);
echo "User model updated.\n";
?>
