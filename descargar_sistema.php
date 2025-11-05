<?php
// Script para descarga automática del ZIP del sistema
$zipUrl = 'https://tudominio.com/path/distribucion_sistema_moderno.zip';  // ← Cambia por la URL real del ZIP
$localFile = __DIR__ . '/distribucion_sistema_moderno.zip';

file_put_contents($localFile, file_get_contents($zipUrl));

header('Content-Description: File Transfer');
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="'.basename($localFile).'"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($localFile));
flush();
readfile($localFile);
exit;
?>
