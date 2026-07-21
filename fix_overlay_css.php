<?php
$file = 'resources/views/layouts/partials/sidebar.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Use regex to replace everything from .avatar-overlay { to </style>
    $pattern = '/\.avatar-overlay\s*\{.*?(?=<\/style>)/s';
    
    $cleanCss = <<<CSS
.avatar-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.45);
    border-radius: 50%;
    opacity: 0;
    transition: opacity 0.2s ease;
    pointer-events: none;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
}
.avatar-container.has-photo .avatar-overlay { pointer-events: auto; cursor: pointer; }
@media (hover: hover) and (pointer: fine) {
    .avatar-container.has-photo:hover .avatar-overlay { opacity: 1; }
}
.avatar-container.has-photo.tapped .avatar-overlay { opacity: 1; }

.avatar-hover-overlay {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
    cursor: pointer;
    color: #fff;
    font-size: 24px;
    z-index: 5;
}
.avatar-wrapper:hover .avatar-hover-overlay {
    opacity: 1;
}

CSS;

    $c = preg_replace($pattern, $cleanCss, $c);

    file_put_contents($file, $c);
}
echo "Cleaned up overlay CSS.\n";
?>
