<?php
$file = 'resources/views/admin/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Remove old togglePassword function
    $oldJsPattern = '/function togglePassword\(\)\s*\{[^\}]*\}[^\}]*\}/is';
    
    // Actually, I can just find it and remove it explicitly
    $oldJs = <<<JS
function togglePassword() {
          const passInput = document.getElementById('inputPassword');
          const passIcon = document.getElementById('togglePasswordIcon');
          if (passInput.type === 'password') {
              passInput.type = 'text';
              passIcon.classList.remove('bi-eye');
              passIcon.classList.add('bi-eye-slash');
          } else {
              passInput.type = 'password';
              passIcon.classList.remove('bi-eye-slash');
              passIcon.classList.add('bi-eye');
          }
      }
JS;
    $c = str_replace($oldJs, '', $c);
    
    file_put_contents($file, $c);
}

echo "Old function removed.\n";
?>
