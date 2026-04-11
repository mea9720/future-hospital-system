<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

User::where('role', 'doctor')->get()->each(function($u) {
    $u->update([
        'rating' => 4.5 + (rand(0, 5) / 10),
        'reviews_count' => rand(50, 250),
        'experience_years' => rand(5, 25)
    ]);
});

echo "Doctors seeded successfully\n";
