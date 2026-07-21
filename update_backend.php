<?php
$content = file_get_contents('app/Http/Controllers/AlumniController.php');

// 1. Update index method (remove angkatan/jenis_kelamin filters, update search)
$index_pattern = '/(\/\/\s*Filter:\s*search by name[\s\S]*?)(?:(?:(?:public function liveSearch)|(?:\$alumnis = \$query->orderBy)))/m';
// wait, matching until $alumnis = $query->orderBy
$content = preg_replace_callback('/(\/\/ Filter: search by name)([\s\S]*?)(\$alumnis = \$query->orderBy)/', function($matches) {
    return $matches[1] . "\n        if (\$request->filled('search')) {\n            \$search = \$request->input('search');\n            \$query->where(function(\$q) use (\$search) {\n                \$q->where('nama', 'like', \"%{\$search}%\")\n                  ->orWhere('angkatan', 'like', \"%{\$search}%\")\n                  ->orWhere('jenis_kelamin', 'like', \"%{\$search}%\");\n            });\n        }\n\n        " . $matches[3];
}, $content);

// 2. Update liveSearch method
$live_search_pattern = '/(\$results = Alumni::where\(\'nama\', \'like\', "%\{\$q\}%"\))(\s*->orderBy\(\'nama\', \'asc\'\))/';
$content = preg_replace($live_search_pattern, "$1\n            ->orWhere('angkatan', 'like', \"%{\$q}%\")\n            ->orWhere('jenis_kelamin', 'like', \"%{\$q}%\")\n$2", $content);

file_put_contents('app/Http/Controllers/AlumniController.php', $content);
echo "Backend updated.\n";
?>
