<?php
$file = 'resources/views/admin/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $old = <<<HTML
                                  <!-- Section Data Pengelola -->
                  <h5 style="margin:16px 20px 0; font-weight:700; font-size:13px; color:#1a1a1a;">Data Pengelola</h5>
HTML;
    
    $new = <<<HTML
                                  <!-- Section Daftar Pengelola -->
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                      <div style="display: flex; align-items: center;">
                          <h5 style="margin:16px 20px 0; font-weight:700; color:#1a1a1a; font-size:13px;">
                              Daftar Pengelola : <span id="totalDataBadge" style="font-weight:700; color: #b71c1c;">{{ \$semuaPengelola->count() }}</span>
                          </h5>
                      </div>
                  </div>
HTML;
    
    $c = str_replace($old, $new, $c);
    file_put_contents($file, $c);
}
echo "Header updated.\n";
?>
