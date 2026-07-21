<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

$oldSuperAdmin = <<<HTML
                  <!-- Section Super Admin -->
                  <h5 style="margin-top:20px; font-weight:700; color:#1a1a1a;">Super Admin</h5>
                  <div class="table-outer mb-4" style="animation:none;">
                      <div class="table-scroll-container pb-2">
                          <div class="desktop-cards p-3">
HTML;
$newSuperAdmin = <<<HTML
                  <!-- Section Super Admin -->
                  <h5 style="margin-top:20px; font-weight:700; color:#1a1a1a;">Super Admin</h5>
                  <div class="desktop-cards mb-4">
HTML;
$content = str_replace($oldSuperAdmin, $newSuperAdmin, $content);

$oldSuperAdminEnd = <<<HTML
                          </div>
                      </div>
                  </div>
  
                  <!-- Section Admin -->
HTML;
$newSuperAdminEnd = <<<HTML
                  </div>
  
                  <!-- Section Admin -->
HTML;
$content = str_replace($oldSuperAdminEnd, $newSuperAdminEnd, $content);

$oldAdmin = <<<HTML
                  <!-- Section Admin -->
                  <h5 style="font-weight:700; color:#1a1a1a;">Admin</h5>
                  <div class="table-outer mb-4" style="animation:none;">
                      <div class="table-scroll-container pb-2">
                          <div class="desktop-cards p-3">
HTML;
$newAdmin = <<<HTML
                  <!-- Section Admin -->
                  <h5 style="font-weight:700; color:#1a1a1a;">Admin</h5>
                  <div class="desktop-cards mb-4">
HTML;
$content = str_replace($oldAdmin, $newAdmin, $content);

$oldAdminEnd = <<<HTML
                          </div>
                      </div>
                  </div>
            </div>
        </div>
    </div>
HTML;
$newAdminEnd = <<<HTML
                  </div>
            </div>
        </div>
    </div>
HTML;
$content = str_replace($oldAdminEnd, $newAdminEnd, $content);

file_put_contents('resources/views/admin/index.blade.php', $content);
echo "Wrappers removed.\n";
?>
