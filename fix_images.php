<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$products = App\Models\Product::all();
foreach ($products as $p) {
    if ($p->image) {
        $fullPath = storage_path('app/public/' . $p->image);
        if (!file_exists($fullPath)) {
            echo "Clearing ID {$p->id}: {$p->image} (file not found)" . PHP_EOL;
            $p->image = null;
            $p->additional_images = null;
            $p->save();
        } else {
            echo "OK ID {$p->id}: {$p->image}" . PHP_EOL;
        }
    } else {
        echo "NULL ID {$p->id}" . PHP_EOL;
    }
}
echo "Done." . PHP_EOL;