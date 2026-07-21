<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

// Define the new HTML block
$newHtml = <<<HTML
                  <!-- Section Data Pengelola -->
                  <h5 style="margin-top:20px; font-weight:700; color:#1a1a1a;">Data Pengelola</h5>
                  <div class="desktop-cards mb-4">
                      @php
                          \$semuaPengelola = \$superAdmins->merge(\$admins);
                      @endphp
                      @foreach(\$semuaPengelola as \$idx => \$a)
                      <div class="alumni-card" style="animation-delay:{{ \$idx * 30 }}ms;">
                          <div class="card-avatar-new" style="margin-bottom: 16px; width:80px; height:80px; display:flex; align-items:center; justify-content:center; background:#f3f4f6; border-radius:50%;">
                              <i class="bi bi-person-fill" style="font-size: 40px; color: #a1a1aa;"></i>
                          </div>
                          <h4 style="font-weight: 700; margin-bottom: 4px; color: #1f2937;">{{ \$a->nama }}</h4>
                          <div style="font-size: 13px; color: #6b7280; margin-bottom: 12px;">{{ \$a->jabatan ?? '-' }}</div>
                          <div style="margin-bottom: 24px;">
                              @if(\$a->role === 'super_admin' || \$a->role === 'superadmin')
                                  <span style="background:#091e99; color:#fff; padding:6px 12px; border-radius:20px; font-size:12px; font-weight:600; box-shadow: 0 4px 10px rgba(9, 30, 153, 0.2);">Super Admin</span>
                              @else
                                  <span style="background:#dc3545; color:#fff; padding:6px 12px; border-radius:20px; font-size:12px; font-weight:600; box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);">Admin</span>
                              @endif
                          </div>
                          <div style="display:flex; gap:8px; width: 100%; justify-content:center;">
                              <button onclick="openAdminModal('view', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action lihat" style="background:#28a745; color:white; border:none; flex:1; justify-content:center;">
                                  <i class="bi bi-eye-fill"></i> Lihat
                              </button>
                              @if(Auth::user()->isSuperAdmin() || Auth::id() == \$a->id)
                              <button onclick="openAdminModal('edit', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none; flex:1; justify-content:center;">
                                  <i class="bi bi-pencil-fill"></i> Edit
                              </button>
                              @endif
                              <button class="btn-card-action hapus" onclick="openDeleteModal({{ \$a->id }}, '{{ addslashes(\$a->nama) }}')" style="background:#E43134; color:white; border:none; flex:1; justify-content:center;">
                                  <i class="bi bi-trash3-fill"></i> Hapus
                              </button>
                          </div>
                      </div>
                      @endforeach
                  </div>
              </div>
          </div>
      </div>
HTML;

// We need to replace everything from "<!-- Section Super Admin -->" up to the closing tags of the content area.
// Using regex to find the start and end precisely.
$pattern = '/<!-- Section Super Admin -->[\s\S]*?<!-- ADMIN MODAL -->/';
$replacement = $newHtml . "\n\n    <!-- ADMIN MODAL -->";

$newContent = preg_replace($pattern, $replacement, $content);

if($newContent !== null) {
    file_put_contents('resources/views/admin/index.blade.php', $newContent);
    echo "Content replaced successfully.\n";
} else {
    echo "Regex failed.\n";
}
?>
