<?php
$file = 'resources/views/admin/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Replace the JS block
    $pattern = '/function filterAdmins\(query\)\s*\{.*?\/\/ Update total badge if exists/is';
    
    $newJs = <<<JS
function filterAdmins(query) {
            query = query.toLowerCase();
            
            let visibleCount = 0;
            
            // Filter cards
            const cards = document.querySelectorAll('.desktop-cards .alumni-card');
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(query)) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Update total badge if exists
JS;
    
    $c = preg_replace($pattern, $newJs, $c);
    file_put_contents($file, $c);
    echo "Fixed JS selector in admin/index.blade.php\n";
}
?>
