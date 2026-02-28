<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Comic;
$comics = Comic::all()->map(function($c){
    return ['id'=>$c->id,'title'=>$c->title,'cover'=>$c->cover];
});
echo json_encode($comics->toArray(), JSON_PRETTY_PRINT);
