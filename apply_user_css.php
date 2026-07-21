<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

$searchPattern = '/\.card-list-container\s*\{.*?\}\s*<\/style>/s';

$replacement = <<<CSS
.card-list-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding-bottom: 30px;
}

.alumni-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
}

.alumni-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

.card-top-row {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-shrink: 0;
}

.card-avatar-new {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #f1f5f9;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.card-zone-2 {
    min-width: 160px;
}

.cz2-name {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 2px;
}

.cz2-nisn, .cz2-angkatan {
    font-size: 12px;
    color: #64748b;
}

.card-info-row {
    display: flex;
    gap: 24px;
    flex: 1;
    font-size: 12.5px;
    color: #475569;
    line-height: 1.6;
}

.card-info-row > div {
    flex: 1;
}

.card-zone-4 {
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex-shrink: 0;
    align-items: flex-end;
}

.btn-card-action {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: filter 0.2s, transform 0.1s;
    border: none;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    width: 85px;
}

.btn-card-action:hover { filter: brightness(1.1); transform: scale(1.03); }
.btn-card-action:active { transform: scale(0.97); }

/* ===== MOBILE (<= 768px) ===== */
@media (max-width: 768px) {
    .alumni-card {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        padding: 16px;
    }

    .card-top-row {
        display: grid;
        grid-template-columns: 60px 1fr;
        gap: 12px;
        align-items: center;
        width: 100%;
    }

    .card-info-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        width: 100%;
        font-size: 12px;
    }

    .card-zone-4 {
        display: flex;
        flex-direction: row;
        gap: 8px;
        width: 100%;
        border-top: 1px solid #eee;
        padding-top: 10px;
        justify-content: center;
    }

    .btn-card-action {
        padding: 7px 16px;
        width: auto;
        min-width: 80px;
        flex: none;
    }
}
</style>
CSS;

$newContent = preg_replace($searchPattern, $replacement, $content);
file_put_contents($file, $newContent);
echo "CSS replaced successfully.";
?>
