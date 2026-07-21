<?php
$content = file_get_contents('app/Http/Controllers/AlumniController.php');

$editPattern = '/(public function edit\(Alumni \$alumni\)\s*\{)/';
$editReplacement = <<<PHP
$1
        if (\\Illuminate\\Support\\Facades\\Auth::guard('alumni')->check()) {
            if (\\Illuminate\\Support\\Facades\\Auth::guard('alumni')->id() !== \$alumni->id) {
                abort(403, 'Anda hanya dapat mengedit data Anda sendiri.');
            }
        }
PHP;
$content = preg_replace($editPattern, $editReplacement, $content);

$updatePattern = '/(public function update\(Request \$request, \$id\)\s*\{\s*\$alumni = Alumni::find\(\$id\);\s*if \(!\$alumni\) \{\s*return response\(\)->json\(\[\'success\' => false, \'message\' => \'Data tidak ditemukan\'\], 404\);\s*\})/';
$updateReplacement = <<<PHP
$1
        if (\\Illuminate\\Support\\Facades\\Auth::guard('alumni')->check()) {
            if (\\Illuminate\\Support\\Facades\\Auth::guard('alumni')->id() != \$alumni->id) {
                return response()->json(['success' => false, 'message' => 'Anda hanya dapat mengedit data Anda sendiri.'], 403);
            }
        }
PHP;
$content = preg_replace($updatePattern, $updateReplacement, $content);

$destroyPattern = '/(public function destroy\(\$id\)\s*\{\s*\$alumni = Alumni::find\(\$id\);\s*if \(!\$alumni\) \{\s*return response\(\)->json\(\[\'success\' => false, \'message\' => \'Data tidak ditemukan\'\], 404\);\s*\})/';
$destroyReplacement = <<<PHP
$1
        if (\\Illuminate\\Support\\Facades\\Auth::guard('alumni')->check()) {
            return response()->json(['success' => false, 'message' => 'Alumni tidak dapat menghapus data.'], 403);
        }
PHP;
$content = preg_replace($destroyPattern, $destroyReplacement, $content);

file_put_contents('app/Http/Controllers/AlumniController.php', $content);
echo "AlumniController secured for alumni edit.\n";
?>
