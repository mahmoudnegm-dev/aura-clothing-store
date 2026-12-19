<?php
// One-time installer: extracts the uploaded archive into this directory.
if (($_GET['t'] ?? '') !== 'LHJ00QjifV0LAjd8') { http_response_code(403); exit('forbidden'); }
set_time_limit(0);
header('Content-Type: text/plain; charset=utf-8');
$file = __DIR__.'/app.dat';
if (! file_exists($file)) { $file = __DIR__.'/app.zip'; }
if (! file_exists($file)) { exit('archive not found'); }
$zip = new ZipArchive();
if ($zip->open($file) !== true) { exit('cannot open archive'); }
$ok = $zip->extractTo(__DIR__);
$n = $zip->numFiles;
$zip->close();
echo $ok ? "extracted $n entries\n" : "extract failed\n";
echo is_dir(__DIR__.'/vendor') ? "vendor ok\n" : "vendor missing\n";
echo is_file(__DIR__.'/artisan') ? "artisan ok\n" : "artisan missing\n";
echo is_file(__DIR__.'/public/deploy.php') ? "deploy.php ok\n" : "deploy.php missing\n";
