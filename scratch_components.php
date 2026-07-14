<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$components = ['Accommodation', 'Conveyance Allowance', 'Medical Allowance', 'Special Pay'];
foreach(\App\Models\Company::all() as $company) {
    foreach($components as $name) {
        \App\Models\SalaryComponent::firstOrCreate([
            'company_id' => $company->id,
            'name' => $name,
        ], [
            'type' => 'earning'
        ]);
    }
}
echo "Done\n";
