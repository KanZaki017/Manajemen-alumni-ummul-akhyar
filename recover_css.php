<?php
$lines = file('C:/Users/Asus/.gemini/antigravity/brain/41cf4f0b-51f2-4641-8786-cae099a9bc49/.system_generated/logs/transcript_full.jsonl');
foreach (array_reverse($lines) as $line) {
    if (strpos($line, '.alumni-card {') !== false && strpos($line, '/* ===== CARD LIST ===== */') !== false) {
        $data = json_decode($line, true);
        if (isset($data['content'])) {
            // Find the position of '/* ===== CARD LIST ===== */'
            $start = strpos($data['content'], '/* ===== CARD LIST ===== */');
            $end = strpos($data['content'], '/* ===== MOBILE RESPONSIVE (<= 768px) ===== */', $start);
            if ($start !== false && $end !== false) {
                $css = substr($data['content'], $start, $end - $start);
                file_put_contents('recovered_css.txt', $css);
                echo "Found and saved to recovered_css.txt\n";
                break;
            }
        }
    }
}
?>
