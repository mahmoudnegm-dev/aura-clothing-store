<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (($_GET['token'] ?? '') !== 'LHJ00QjifV0LAjd8') { http_response_code(403); exit('forbidden'); }
$out = [];
$out['reviews_deleted'] = App\Models\Review::query()->delete();
foreach (['view:clear', 'config:clear', 'route:clear'] as $cmd) {
    Illuminate\Support\Facades\Artisan::call($cmd);
    $out[$cmd] = trim(Illuminate\Support\Facades\Artisan::output());
}
$out['reviews_left'] = App\Models\Review::count();
$out['products'] = App\Models\Product::count();
$out['variants'] = App\Models\ProductVariant::count();
header('Content-Type: application/json');
echo json_encode($out);
