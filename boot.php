<?php
// One-time installer. Lives in public/ because .htaccess rewrites into it,
// and extracts the archive one level up (the Laravel root).
if (($_GET['t'] ?? '') !== 'LHJ00QjifV0LAjd8') { http_response_code(403); exit('forbidden'); }
set_time_limit(0);
header('Content-Type: text/plain; charset=utf-8');
$root = dirname(__DIR__);
$file = $root.'/app.zip';
if (! file_exists($file)) { $file = $root.'/app.dat'; }
if (! file_exists($file)) { exit('archive not found in '.$root); }
$zip = new ZipArchive();
if ($zip->open($file) !== true) { exit('cannot open archive'); }
$ok = $zip->extractTo($root);
$n = $zip->numFiles;
$zip->close();
echo $ok ? "extracted $n entries into root\n" : "extract failed\n";
echo is_dir($root.'/vendor') ? "vendor ok\n" : "vendor missing\n";
echo is_dir($root.'/public/images/products') ? "images ok\n" : "images missing\n";
echo is_file($root.'/public/deploy.php') ? "deploy.php ok\n" : "deploy.php missing\n";
