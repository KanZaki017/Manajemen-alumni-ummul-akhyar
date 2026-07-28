<?php
$file = 'resources/views/auth/login.blade.php';
$html = file_get_contents($file);

// 1. Add transition to .floating-illustration
$oldCss = <<<EOT
        .floating-illustration {
            width: 90%;
            max-width: 600px;
            height: auto;
EOT;
$newCss = <<<EOT
        .floating-illustration {
            width: 90%;
            max-width: 600px;
            height: auto;
            transition: opacity 0.3s ease;
EOT;
$html = str_replace($oldCss, $newCss, $html);

// 2. Add logic to openPopover()
$oldOpen = <<<EOT
            function openPopover() {
                guidePopover.classList.add('show');
                if(guideOverlay) guideOverlay.classList.add('show');
                btnPanduan.setAttribute('aria-expanded', 'true');
                guidePopover.focus();
            }
EOT;
$newOpen = <<<EOT
            function openPopover() {
                guidePopover.classList.add('show');
                if(guideOverlay) guideOverlay.classList.add('show');
                btnPanduan.setAttribute('aria-expanded', 'true');
                guidePopover.focus();
                
                if (window.innerWidth >= 992) {
                    const illustrasiEl = document.querySelector('.floating-illustration');
                    if (illustrasiEl) {
                        illustrasiEl.style.opacity = '0';
                        illustrasiEl.style.pointerEvents = 'none';
                    }
                }
            }
EOT;
$html = str_replace($oldOpen, $newOpen, $html);

// 3. Add logic to closePopover()
$oldClose = <<<EOT
            function closePopover() {
                guidePopover.classList.remove('show');
                if(guideOverlay) guideOverlay.classList.remove('show');
                btnPanduan.setAttribute('aria-expanded', 'false');
                btnPanduan.focus();
            }
EOT;
$newClose = <<<EOT
            function closePopover() {
                guidePopover.classList.remove('show');
                if(guideOverlay) guideOverlay.classList.remove('show');
                btnPanduan.setAttribute('aria-expanded', 'false');
                btnPanduan.focus();
                
                if (window.innerWidth >= 992) {
                    const illustrasiEl = document.querySelector('.floating-illustration');
                    if (illustrasiEl) {
                        illustrasiEl.style.opacity = '1';
                        illustrasiEl.style.pointerEvents = 'auto';
                    }
                }
            }
EOT;
$html = str_replace($oldClose, $newClose, $html);

file_put_contents($file, $html);
echo "Logic Updated\n";
?>
