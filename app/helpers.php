<?php

if (!function_exists('avatarColor')) {
    /**
     * Generate a consistent avatar background color from a name string.
     * The color is deterministic — the same name always returns the same color.
     *
     * @param string $name
     * @return string  Hex color string, e.g. "#7D5BA6"
     */
    function avatarColor(?string $name): string
    {
        $name = $name ?? 'A';
        $colors = [
            '#7D5BA6', '#1A2980', '#E43134', '#3CE683',
            '#E6B03C', '#2196F3', '#FF5722', '#009688',
            '#9C27B0', '#795548', '#3F51B5', '#00BCD4',
            '#607D8B', '#8BC34A', '#FF9800', '#F44336',
        ];

        $hash = 0;
        for ($i = 0, $len = mb_strlen($name); $i < $len; $i++) {
            $hash = mb_ord(mb_substr($name, $i, 1)) + (($hash << 5) - $hash);
        }

        return $colors[abs($hash) % count($colors)];
    }
}
