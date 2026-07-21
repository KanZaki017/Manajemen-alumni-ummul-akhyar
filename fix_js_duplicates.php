<?php
function fixDuplicates($file) {
    if (file_exists($file)) {
        $c = file_get_contents($file);
        
        $pattern = '/\s*\/\/\s*Touch Logic for mobile photo overlay.*?\n    \}/is';
        
        // Remove ALL occurrences
        $c = preg_replace($pattern, '', $c);
        
        // Re-add exactly ONE occurrence right before the last </script>
        $touchLogic = <<<JS
    
    // Touch Logic for mobile photo overlay
    const photoSquare = document.getElementById('photoUploadTrigger');
    if (photoSquare) {
        photoSquare.addEventListener('click', function(e) {
            if (window.matchMedia('(hover: none)').matches && this.classList.contains('has-photo')) {
                // If it's a tap on mobile and has photo, don't trigger file input yet if it's not tapped
                if (!this.classList.contains('tapped')) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.classList.add('tapped');
                }
            }
        });
        
        document.addEventListener('click', function(e) {
            if (photoSquare && !photoSquare.contains(e.target)) {
                photoSquare.classList.remove('tapped');
            }
        });
    }

JS;
        $pos = strrpos($c, '</script>');
        if ($pos !== false) {
            $c = substr_replace($c, $touchLogic . "</script>", $pos, 9);
        }
        
        file_put_contents($file, $c);
    }
}

fixDuplicates('resources/views/alumni/index.blade.php');
fixDuplicates('resources/views/admin/index.blade.php');

echo "Duplicate JS logic removed.\n";
?>
