<?php
$file = 'resources/views/alumni/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // 1. Add JS constants
    $c = preg_replace(
        '/const IS_ADMIN = \{\{ Auth::user\(\)->isAdmin\(\) \? \'true\' : \'false\' \}\};/',
        "const IS_ADMIN = {{ Auth::user()->isAdmin() ? 'true' : 'false' }};\n        const IS_SUPER_ADMIN = {{ Auth::guard('web')->check() && Auth::user()->isSuperAdmin() ? 'true' : 'false' }};\n        const IS_ALUMNI = {{ Auth::guard('alumni')->check() ? 'true' : 'false' }};\n        const AUTH_ALUMNI_ID = {{ Auth::guard('alumni')->check() ? Auth::guard('alumni')->id() : 'null' }};",
        $c
    );
    
    // 2. Change Mobile Card Blade Conditions
    $oldBlade = "@if(Auth::user()->isAdmin())\n                          <button onclick=\"openAlumniModal('edit', {{ \$alumni->id }})\" class=\"btn-card-action edit\" style=\"background:#ffc107; color:#000; border:none;\">\n                              <i class=\"bi bi-pencil-fill\"></i> Edit\n                          </button>\n                          <button class=\"btn-card-action hapus\" onclick=\"openDeleteModal({{ \$alumni->id }}, this.dataset.nama)\" data-nama=\"{{ \$alumni->nama }}\" style=\"background:#B71C1C; color:#fff; border:none;\">\n                              <i class=\"bi bi-trash3-fill\"></i> Hapus\n                          </button>\n                          @endif";
    
    // Wait, the background of delete in old might be #E43134 or #B71C1C because of my previous fix. Let's use preg_replace.
    $bladePattern = '/@if\(Auth::user\(\)->isAdmin\(\)\)\s*<button onclick="openAlumniModal\(\'edit\', \{\{ \$alumni->id \}\}\)" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">\s*<i class="bi bi-pencil-fill"><\/i> Edit\s*<\/button>\s*<button class="btn-card-action hapus" onclick="openDeleteModal\(\{\{ \$alumni->id \}\}, this\.dataset\.nama\)" data-nama="\{\{ \$alumni->nama \}\}" style="background:.*?; color:.*?; border:none;">\s*<i class="bi bi-trash3-fill"><\/i> Hapus\s*<\/button>\s*@endif/is';
    
    $newBlade = <<<BLADE
@if(Auth::user()->isAdmin() || (Auth::guard('alumni')->check() && Auth::guard('alumni')->id() == \$alumni->id))
                          <button onclick="openAlumniModal('edit', {{ \$alumni->id }})" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                              <i class="bi bi-pencil-fill"></i> Edit
                          </button>
                          @endif
                          @if(Auth::user()->isAdmin())
                          <button class="btn-card-action hapus" onclick="openDeleteModal({{ \$alumni->id }}, this.dataset.nama)" data-nama="{{ \$alumni->nama }}" style="background:#B71C1C; color:#fff; border:none;">
                              <i class="bi bi-trash3-fill"></i> Hapus
                          </button>
                          @endif
BLADE;
    $c = preg_replace($bladePattern, $newBlade, $c);
    
    // 3. Change Desktop Table JS Condition (adminBtns)
    $oldJsDesktop = '/const adminBtns = IS_ADMIN \? `\s*<button onclick="openAlumniModal\(\'edit\',\$\{a\.id\}\)" class="btn-aksi edit">\s*<i class="bi bi-pencil-fill"><\/i> Edit\s*<\/button>\s*<button class="btn-aksi hapus" onclick="openDeleteModal\(\$\{a\.id\}, \'\$\{\(a\.nama \?\? \'\'\)\.replace\(\/\'\/g, "\\\\\\\'"\)\}\'\)" data-nama="\$\{safe\(a\.nama\)\}">\s*<i class="bi bi-trash3-fill"><\/i> Hapus\s*<\/button>\s*` : \'\';/is';
    
    $newJsDesktop = <<<JS
const adminBtns = (IS_ADMIN || (IS_ALUMNI && AUTH_ALUMNI_ID == a.id)) ? `
                  <button onclick="openAlumniModal('edit',\${a.id})" class="btn-aksi edit">
                      <i class="bi bi-pencil-fill"></i> Edit
                  </button>
                  \${IS_ADMIN ? `<button class="btn-aksi hapus" onclick="openDeleteModal(\${a.id}, '\${(a.nama ?? '').replace(/'/g, "\\\\'")}')" data-nama="\${safe(a.nama)}">
                      <i class="bi bi-trash3-fill"></i> Hapus
                  </button>` : ''}
              ` : '';
JS;
    $c = preg_replace($oldJsDesktop, $newJsDesktop, $c);

    // 4. Change Mobile Card JS Condition (adminItems)
    // There are color changes in mobile buttons: background:#ffc107; color:#000; border:none; and #B71C1C for hapus.
    $oldJsMobile = '/const adminItems = IS_ADMIN \? `\s*<button onclick="openAlumniModal\(\'edit\', \$\{a\.id\}\)" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">\s*<i class="bi bi-pencil-fill"><\/i> Edit\s*<\/button>\s*<button class="btn-card-action hapus" onclick="openDeleteModal\(\$\{a\.id\}, \'\$\{\(a\.nama \?\? \'\'\)\.replace\(\/\'\/g, "\\\\\\\'"\)\}\'\)" data-nama="\$\{safe\(a\.nama\)\}" style="background:.*?; color:.*?; border:none;">\s*<i class="bi bi-trash3-fill"><\/i> Hapus\s*<\/button>` : \'\';/is';

    $newJsMobile = <<<JS
const adminItems = (IS_ADMIN || (IS_ALUMNI && AUTH_ALUMNI_ID == a.id)) ? `
                          <button onclick="openAlumniModal('edit', \${a.id})" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                              <i class="bi bi-pencil-fill"></i> Edit
                          </button>
                          \${IS_ADMIN ? `<button class="btn-card-action hapus" onclick="openDeleteModal(\${a.id}, '\${(a.nama ?? '').replace(/'/g, "\\\\'")}')" data-nama="\${safe(a.nama)}" style="background:#B71C1C; color:#fff; border:none;">
                              <i class="bi bi-trash3-fill"></i> Hapus
                          </button>` : ''}` : '';
JS;
    $c = preg_replace($oldJsMobile, $newJsMobile, $c);
    
    file_put_contents($file, $c);
}

echo "Alumni RBAC updated.\n";
?>
