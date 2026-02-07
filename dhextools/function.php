<?php 
date_default_timezone_set("Asia/Jakarta");
function db()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['db_config'])) {
        die('Konfigurasi database belum diset');
    }

    $cfg = $_SESSION['db_config'];

    static $conn = null;

    if ($conn === null) {
        $conn = new mysqli(
            $cfg['host'],
            $cfg['user'],
            $cfg['pass'],
            $cfg['name'] ?? ''
        );

        if ($conn->connect_error) {
            die('Koneksi database gagal: ' . $conn->connect_error);
        }
    }

    return $conn;
}

function moveFolderToTrash($sourcePath)
{
    $trashBase = 'dhextools/trash';

    // Pastikan folder sumber ada
    if (!is_dir($sourcePath)) {
        return false;
    }

    // Buat folder trash jika belum ada
    if (!is_dir($trashBase)) {
        mkdir($trashBase, 0777, true);
    }

    // Nama folder asli
    $folderName = basename($sourcePath);

    // Tambahkan timestamp biar tidak bentrok
    $destination = $trashBase . '/' . $folderName . '_' . time();

    // Copy folder
    copyFolder($sourcePath, $destination);

    // Hapus folder asli
    deleteFolder($sourcePath);

    return true;
}

function copyFolder($src, $dst)
{
    mkdir($dst, 0777, true);

    $files = scandir($src);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            if (is_dir("$src/$file")) {
                copyFolder("$src/$file", "$dst/$file");
            } else {
                copy("$src/$file", "$dst/$file");
            }
        }
    }
}

function deleteFolder($dir)
{
    if (!is_dir($dir)) return;

    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $path = "$dir/$file";
            if (is_dir($path)) {
                deleteFolder($path);
            } else {
                unlink($path);
            }
        }
    }
    rmdir($dir);
}
function deletePermanent($folderName)
{
    $trashBase = 'dhextools/trash';
    $targetPath = $trashBase . '/' . basename($folderName);

    // Proteksi: pastikan masih di dalam trash
    if (!is_dir($targetPath)) {
        return false;
    }

    // Eksekusi hapus rekursif
    deleteFolder($targetPath);

    return true;
}

function restoreFolder($path, $restoreBasePath = "/")
{
    $trashFolderPath = "dhextools/trash/" . $path;
    // Pastikan folder trash ada
    if (!is_dir($trashFolderPath)) {
        return false;
    }

    // Ambil nama folder trash
    $trashFolderName = basename($trashFolderPath);

    // Hilangkan timestamp (_123456789)
    $originalName = preg_replace('/_\d+$/', '', $trashFolderName);

    $restorePath = rtrim($restoreBasePath, '/') . '/' . $originalName;

    // Jika folder tujuan sudah ada, tambahkan suffix
    if (is_dir($restorePath)) {
        $restorePath .= '_restored_' . time();
    }

    // Copy kembali ke lokasi asal
    copyFolder($trashFolderPath, $restorePath);

    // Hapus dari trash
    deleteFolder($trashFolderPath);

    return true;
}

function renameFolder($oldName, $newName, $basePath = null)
{
    // Base path default: document root
    $basePath = $basePath ?? $_SERVER['DOCUMENT_ROOT'];

    // Amankan nama folder
    $oldName = basename($oldName);
    $newName = basename($newName);

    $oldPath = rtrim($basePath, '/') . '/' . $oldName;
    $newPath = rtrim($basePath, '/') . '/' . $newName;

    // Cek folder lama ada
    if (!is_dir($oldPath)) {
        return ['status' => false, 'msg' => 'Folder asal tidak ditemukan'];
    }

    // Cegah overwrite
    if (is_dir($newPath)) {
        return ['status' => false, 'msg' => 'Nama folder sudah digunakan'];
    }

    // Rename
    if (rename($oldPath, $newPath)) {
        return ['status' => true, 'msg' => 'Folder berhasil diubah'];
    }

    return ['status' => false, 'msg' => 'Gagal mengubah nama folder'];
}

function renameDatabase(mysqli $conn, string $oldDb, string $newDb, bool $dropOld = true)
{
    // cek database lama
    $check = $conn->query("SHOW DATABASES LIKE '{$oldDb}'");
    if ($check->num_rows === 0) {
        return ['status' => false, 'message' => 'Database lama tidak ditemukan'];
    }

    // buat database baru
    if (!$conn->query("CREATE DATABASE `$newDb`")) {
        return ['status' => false, 'message' => 'Gagal membuat database baru'];
    }

    // ambil semua tabel
    $tables = $conn->query("SHOW TABLES FROM `$oldDb`");
    while ($row = $tables->fetch_array()) {
        $table = $row[0];
        $sql = "RENAME TABLE `$oldDb`.`$table` TO `$newDb`.`$table`";
        if (!$conn->query($sql)) {
            return ['status' => false, 'message' => "Gagal memindahkan tabel $table"];
        }
    }

    // hapus database lama (opsional)
    if ($dropOld) {
        $conn->query("DROP DATABASE `$oldDb`");
    }

    return ['status' => true, 'message' => 'Database berhasil diubah namanya'];
}

function createDatabase(mysqli $conn, string $dbName, string $charset = 'utf8mb4', string $collation = 'utf8mb4_general_ci')
{
    // database yang tidak boleh dibuat
    $reserved = [
        'information_schema',
        'mysql',
        'performance_schema',
        'sys'
    ];

    // validasi nama database
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
        return ['status' => false, 'message' => 'Nama database tidak valid'];
    }

    // blok nama database sistem
    if (in_array($dbName, $reserved)) {
        return ['status' => false, 'message' => 'Nama database tidak diperbolehkan'];
    }

    // cek apakah database sudah ada
    $check = $conn->query("SHOW DATABASES LIKE '{$dbName}'");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Database sudah ada'];
    }

    // buat database
    $sql = "CREATE DATABASE `$dbName` CHARACTER SET $charset COLLATE $collation";
    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Database berhasil dibuat'];
    }

    return ['status' => false, 'message' => 'Gagal membuat database'];
}


function deleteDatabase(mysqli $conn, string $dbName)
{
    $protected = [
        'information_schema',
        'mysql',
        'performance_schema',
        'sys'
    ];

    // blok database sistem
    if (in_array($dbName, $protected)) {
        return ['status' => false, 'message' => 'Database sistem tidak boleh dihapus'];
    }

    // cek database ada atau tidak
    $check = $conn->query("SHOW DATABASES LIKE '{$dbName}'");
    if ($check->num_rows === 0) {
        return ['status' => false, 'message' => 'Database tidak ditemukan'];
    }

    // hapus database
    if ($conn->query("DROP DATABASE `$dbName`")) {
        return ['status' => true, 'message' => 'Database berhasil dihapus'];
    }

    return ['status' => false, 'message' => 'Gagal menghapus database'];
}