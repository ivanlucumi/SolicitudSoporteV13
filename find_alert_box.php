<?php

$dir = new RecursiveDirectoryIterator('C:/laragon/www/SolicitudSoporteVer13');
$ite = new RecursiveIteratorIterator($dir);

foreach($ite as $file) {
    if ($file->isFile() && in_array($file->getExtension(), ['php', 'html'])) {
        $content = file_get_contents($file->getPathname());
        if (strpos($content, 'partials.alert-box') !== false) {
            echo $file->getPathname() . "\n";
        }
    }
}
