<?php
$zip = new ZipArchive();
$zipFile = __DIR__ . '/desa-bumirejo-siap-upload.zip';

if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
    $dir = __DIR__;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    $count = 0;
    foreach ($iterator as $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($dir) + 1);
            $relativePath = str_replace('\\', '/', $relativePath);
            
            // Skip zip file itself and build script
            if ($relativePath === 'desa-bumirejo-siap-upload.zip' || $relativePath === 'build_zip.php' || strpos($relativePath, '.git') === 0) {
                continue;
            }
            
            $zip->addFile($filePath, $relativePath);
            $count++;
        }
    }
    
    // Also add .htaccess explicitly if skipped by SKIP_DOTS or directory iterator
    if (file_exists($dir . '/.htaccess')) {
        $zip->addFile($dir . '/.htaccess', '.htaccess');
    }
    if (file_exists($dir . '/data/.htaccess')) {
        $zip->addFile($dir . '/data/.htaccess', 'data/.htaccess');
    }

    $zip->close();
    echo "SUCCESS: Added $count files. Zip size: " . filesize($zipFile) . " bytes\n";
} else {
    echo "ERROR: Could not open zip\n";
}

