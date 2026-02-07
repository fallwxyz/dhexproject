<?php
header('Content-Type: application/json');

$exclude = [
    '.', '..',
    'dhextools',
    '$RECYCLE.BIN',
    'System Volume Information'
];

if(isset($_GET['q'])){
    $root = $_SERVER['DOCUMENT_ROOT'];
    $keyword = strtolower(trim($_GET['q'] ?? ''));

    $data = [];

    foreach (scandir($root) as $folder) {

        if (in_array($folder, $exclude)) continue;

        if ($keyword && strpos(strtolower($folder), $keyword) === false) {
            continue;
        }

        $fullPath = $root . '/' . $folder;

        if (is_dir($fullPath)) {
            $data[] = [
                'name'    => $folder,
                'created' => date('d/m/Y H:i', filectime($fullPath)),
                'updated' => date('d/m/Y H:i', filemtime($fullPath))
            ];
        }
    }
    echo json_encode($data);
}
if(isset($_GET['r'])){
    $root = "trash";
    $keyword = strtolower(trim($_GET['r'] ?? ''));

    $data = [];

    foreach (scandir($root) as $folder) {

        if (in_array($folder, $exclude)) continue;

        if ($keyword && strpos(strtolower($folder), $keyword) === false) {
            continue;
        }

        $fullPath = $root . '/' . $folder;

        if (is_dir($fullPath)) {
            $data[] = [
                'name'    => $folder,
                'created' => date('d/m/Y H:i', filectime($fullPath)),
                'updated' => date('d/m/Y H:i', filemtime($fullPath))
            ];
        }
    }
    echo json_encode($data);
}