<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$search = <<<HTML
@include('layouts.partials.delete-modal', ['deleteModalId' => 'deleteModal', 'deleteNamaId' => 'deleteAlumniName', 'confirmBtnId' => 'btnModalHapus', 'cancelFn' => 'closeDeleteModal()'])

@include('layouts.partials.toast')
HTML;

if (strpos($content, $search) !== false) {
    $content = str_replace($search, '', $content);
    
    $bodySearch = '<body>';
    $replacement = <<<HTML
<body>
    @include('layouts.partials.delete-modal', ['deleteModalId' => 'deleteModal', 'deleteNamaId' => 'deleteAlumniName', 'confirmBtnId' => 'btnModalHapus', 'cancelFn' => 'closeDeleteModal()'])
    @include('layouts.partials.toast')
HTML;
    $content = str_replace($bodySearch, $replacement, $content);
    
    file_put_contents('resources/views/alumni/index.blade.php', $content);
    echo "Moved delete-modal and toast to top.";
} else {
    echo "Could not find the include block exactly as written.";
}
?>
