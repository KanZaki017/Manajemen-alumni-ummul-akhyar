<?php
// Fix alumni/index.blade.php cancel buttons
$indexContent = file_get_contents('resources/views/alumni/index.blade.php');
$indexContent = preg_replace('/(\.btn-secondary-action\s*\{)[\s\S]*?(\})/', "$1\n            background: #f8fafc;\n            color: #334155;\n            border: 1px solid #e2e8f0;\n        $2", $indexContent);
$indexContent = preg_replace('/(\.btn-secondary-action:hover\s*\{)[\s\S]*?(\})/', "$1\n            background: #f1f5f9;\n            filter: brightness(0.97);\n        $2", $indexContent);
file_put_contents('resources/views/alumni/index.blade.php', $indexContent);

// Fix delete-modal cancel buttons
$deleteContent = file_get_contents('resources/views/layouts/partials/delete-modal.blade.php');
$deleteContent = preg_replace('/(\.btn-modal-kembali\s*\{)[\s\S]*?(\})/', "$1\n            background: #f8fafc;\n            color: #334155;\n            border: 1px solid #e2e8f0;\n        $2", $deleteContent);
$deleteContent = preg_replace('/(\.btn-modal-kembali:hover\s*\{)[\s\S]*?(\})/', "$1\n            background: #f1f5f9;\n            filter: brightness(0.97);\n        $2", $deleteContent);
file_put_contents('resources/views/layouts/partials/delete-modal.blade.php', $deleteContent);

// Fix alumni/create.blade.php and edit.blade.php cancel buttons
$createContent = file_get_contents('resources/views/alumni/create.blade.php');
$createContent = preg_replace('/(\.btn-secondary-custom\s*\{)[\s\S]*?(\})/', "$1\n            background: #f8fafc;\n            color: #334155;\n            border: 1px solid #e2e8f0;\n        $2", $createContent);
$createContent = preg_replace('/(\.btn-secondary-custom:hover\s*\{)[\s\S]*?(\})/', "$1\n            background: #f1f5f9;\n            filter: brightness(0.97);\n        $2", $createContent);
file_put_contents('resources/views/alumni/create.blade.php', $createContent);

$editContent = file_get_contents('resources/views/alumni/edit.blade.php');
$editContent = preg_replace('/(\.btn-secondary-custom\s*\{)[\s\S]*?(\})/', "$1\n            background: #f8fafc;\n            color: #334155;\n            border: 1px solid #e2e8f0;\n        $2", $editContent);
$editContent = preg_replace('/(\.btn-secondary-custom:hover\s*\{)[\s\S]*?(\})/', "$1\n            background: #f1f5f9;\n            filter: brightness(0.97);\n        $2", $editContent);
file_put_contents('resources/views/alumni/edit.blade.php', $editContent);

echo "Cancel buttons updated.\n";
?>
