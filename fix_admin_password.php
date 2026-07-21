<?php
$file = 'resources/views/admin/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // 1. Replace the input wrapper
    // The current input wrapper in the file:
    // <div style="position:relative;">
    //     <input type="text" name="password" id="inputPassword" class="form-control" required>
    //     <i class="bi bi-eye-slash" id="togglePasswordIcon" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; color:#091e99; font-size:16px;" onclick="togglePassword()"></i>
    // </div>
    
    $oldInput = '/<div style="position:relative;">\s*<input type="text" name="password" id="inputPassword" class="form-control" required>\s*<i class="bi bi-eye-slash" id="togglePasswordIcon" style="position:absolute; right:12px; top:50%; transform:translateY\(-50%\); cursor:pointer; color:#091e99; font-size:16px;" onclick="togglePassword\(\)"><\/i>\s*<\/div>/is';
    
    $newInput = <<<HTML
<div style="position:relative;">
                                      <input type="text" name="password" id="inputPassword" 
                                          autocomplete="new-password" class="form-control" required>
                                      <button type="button" id="btnTogglePassword"
                                          onclick="togglePasswordVisibility()"
                                          style="position:absolute; right:10px; top:50%; 
                                          transform:translateY(-50%); background:none; 
                                          border:none; cursor:pointer; color:#6b7280; 
                                          font-size:16px; padding:0; line-height:1;">
                                          <i class="bi bi-eye" id="iconTogglePassword"></i>
                                      </button>
                                  </div>
HTML;
    $c = preg_replace($oldInput, $newInput, $c);

    // 2. Replace Javascript function
    $oldJs = '/function togglePassword\(\) \{\s*const passInput = document\.getElementById\(\'inputPassword\'\);\s*const passIcon = document\.getElementById\(\'togglePasswordIcon\'\);\s*if \(passInput\.type === \'password\'\) \{\s*passInput\.type = \'text\';\s*passIcon\.classList\.remove\(\'bi-eye\'\);\s*passIcon\.classList\.add\(\'bi-eye-slash\'\);\s*\} else \{\s*passInput\.type = \'password\';\s*passIcon\.classList\.remove\(\'bi-eye-slash\'\);\s*passIcon\.classList\.add\(\'bi-eye\'\);\s*\}\s*\}/is';
    
    $newJs = <<<JS
function togglePasswordVisibility() {
          const input = document.getElementById('inputPassword');
          const icon = document.getElementById('iconTogglePassword');
          if (input.type === 'text') {
              input.type = 'password';
              icon.className = 'bi bi-eye-slash';
          } else {
              input.type = 'text';
              icon.className = 'bi bi-eye';
          }
      }
JS;
    
    // Fallback if regex doesn't match perfectly
    if (preg_match($oldJs, $c)) {
        $c = preg_replace($oldJs, $newJs, $c);
    } else {
        // Just append the new function before the first function we can find
        $c = str_replace("function openAdminModal", $newJs . "\n\n      function openAdminModal", $c);
    }

    // 3. Inject reset into openAdminModal
    // When mode is add, edit, or view
    // Mode Add: document.getElementById('inputPassword').value = '';
    $c = str_replace(
        "document.getElementById('inputPassword').required = true;\n            document.getElementById('inputPassword').value = '';",
        "document.getElementById('inputPassword').required = true;\n            document.getElementById('inputPassword').value = '';\n            document.getElementById('inputPassword').type = 'text';\n            document.getElementById('iconTogglePassword').className = 'bi bi-eye';",
        $c
    );
    
    // Mode Edit: document.getElementById('inputPassword').required = false;
    $c = preg_replace(
        "/document\.getElementById\('inputPassword'\)\.required = false;\s*document\.getElementById\('inputPassword'\)\.value = '';/",
        "document.getElementById('inputPassword').required = false;\n            document.getElementById('inputPassword').value = '';\n            document.getElementById('inputPassword').type = 'text';\n            document.getElementById('iconTogglePassword').className = 'bi bi-eye';",
        $c
    );

    file_put_contents($file, $c);
}

echo "Password toggle updated.\n";
?>
