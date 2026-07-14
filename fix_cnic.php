<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$employees = Illuminate\Support\Facades\DB::table('employees')->get();
$fixedCount = 0;

foreach ($employees as $e) {
    try {
        if (strlen($e->cnic_number) > 30) {
            decrypt($e->cnic_number);
        }
    } catch (\Throwable $ex) {
        Illuminate\Support\Facades\DB::table('employees')
            ->where('id', $e->id)
            ->update(['cnic_number' => encrypt('00000-0000000-0')]);
        $fixedCount++;
        echo "Fixed employee ID: {$e->id}\n";
    }
}

echo "Done. Fixed {$fixedCount} employees.\n";
