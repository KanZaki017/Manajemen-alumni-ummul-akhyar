<?php
$file = 'resources/views/admin/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $jsString = <<<JS
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchInputMobile = document.getElementById('searchInputMobile');
        
        function filterAdmins(query) {
            query = query.toLowerCase();
            
            let visibleCount = 0;
            
            // Filter desktop table rows
            const rows = document.querySelectorAll('.data-table tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Filter mobile cards
            const cards = document.querySelectorAll('.card-list-container .alumni-card');
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(query)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Update total badge if exists
            const badge = document.getElementById('totalDataBadge');
            if (badge) {
                // Since mobile and desktop duplicate data, visibleCount holds the correct number of distinct records 
                // ONLY if we just count rows.
                badge.textContent = visibleCount;
            }
        }
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                if (searchInputMobile) searchInputMobile.value = this.value;
                filterAdmins(this.value);
            });
            
            // Prevent form submit if we just want live filtering
            const form = document.getElementById('searchForm');
            if(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                });
            }
        }
        
        if (searchInputMobile) {
            searchInputMobile.addEventListener('input', function() {
                if (searchInput) searchInput.value = this.value;
                filterAdmins(this.value);
            });
            
            const formMobile = document.getElementById('searchFormMobile');
            if(formMobile) {
                formMobile.addEventListener('submit', function(e) {
                    e.preventDefault();
                });
            }
        }
    });
</script>
</body>
JS;
    
    // Add the script before </body>
    if (!str_contains($c, 'function filterAdmins(query)')) {
        $c = str_replace('</body>', $jsString, $c);
        file_put_contents($file, $c);
        echo "Live search JS added to admin/index.blade.php\n";
    } else {
        echo "Live search JS already exists.\n";
    }
}
?>
