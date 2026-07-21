<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// We will totally replace the base .alumni-card and its children CSS.
$pattern = '/\.alumni-card \{[\s\S]*?@media \(max-width: 768px\) \{[\s\S]*?\.btn-card-action:hover \{ opacity: 0\.85; \}\s*\}/m';

$new_css = <<<'CSS'
.alumni-card {
            background: #fff;
            border-radius: 12px;
            display: grid;
            grid-template-columns: 80px 1.5fr 1fr 1.5fr 100px;
            gap: 16px;
            align-items: center;
            padding: 16px 20px;
            margin-top: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            position: relative;
            animation: rowFadeIn 0.3s ease both;
        }
        
        .card-top-row { display: contents; }
        
        .card-avatar-new {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #f0f0f0;
            overflow: hidden;
        }

        .card-zone-2, .card-zone-3 {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .cz2-name { font-size: 15.5px; font-weight: 700; color: #1a1a1a; margin-bottom: 2px; }
        .cz2-nisn, .cz2-angkatan, .cz3-ttl, .cz3-agama { font-size: 13px; color: #666; }

        .card-zone-4 {
            display: flex;
            flex-direction: column;
            gap: 8px;
            justify-self: end;
            width: 100%;
        }
        
        .btn-card-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s;
            width: 100%;
        }
        .btn-card-action:hover { opacity: 0.85; }

        /* ===== MOBILE RESPONSIVE ===== */
        @media (max-width: 768px) {
            .alumni-card {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                padding: 16px;
            }
            .card-top-row {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                width: 100%;
            }
            .card-avatar-new {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
            .card-zone-2, .card-zone-3 {
                width: 100%;
            }
            .card-zone-4 {
                flex-direction: row;
                width: 100%;
                justify-content: flex-end;
                border-top: 1px solid #eee;
                padding-top: 12px;
            }
            .btn-card-action {
                padding: 6px 12px;
                width: auto;
            }
        }
CSS;

if (preg_match($pattern, $content)) {
    $content = preg_replace($pattern, $new_css, $content);
} else {
    echo "CSS pattern not found!\n";
}

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "CSS restored.";
?>
