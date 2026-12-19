<?php
if (($_GET['token'] ?? '') !== 'LHJ00QjifV0LAjd8') { http_response_code(403); exit('forbidden'); }
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
foreach (['view:clear','config:clear','route:clear'] as $c) { Illuminate\Support\Facades\Artisan::call($c); echo $c.' ok; '; }
