<?php
/**
 * Emergency Admin Reset
 * Visit: https://web-production-4987a.up.railway.app/reset_admin.php
 * DELETE after use!
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

echo '<h2>Admin Reset Tool</h2>';

try {
    // Test DB connection
    DB::connection()->getPdo();
    echo '<p style="color:green">✓ Database connected</p>';

    // Check users table
    $count = User::count();
    echo '<p>Total users: ' . $count . '</p>';

    // Show all users
    $users = User::select('id','name','email','role')->get();
    echo '<table border="1" cellpadding="5"><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>';
    foreach($users as $u) {
        echo '<tr><td>'.$u->id.'</td><td>'.$u->name.'</td><td>'.$u->email.'</td><td>'.$u->role.'</td></tr>';
    }
    echo '</table><br>';

    // Reset/create admin
    $admin = User::updateOrCreate(
        ['email' => 'admin'],
        [
            'name'             => 'Administrator',
            'email'            => 'admin',
            'password'         => Hash::make('admin'),
            'role'             => 'admin',
            'profile_complete' => true,
        ]
    );

    echo '<p style="color:green;font-size:18px;"><b>✓ Admin account ready!</b></p>';
    echo '<p>Username: <b>admin</b></p>';
    echo '<p>Password: <b>admin</b></p>';
    echo '<p><a href="/">Go to Login</a></p>';

} catch(\Exception $e) {
    echo '<p style="color:red">Error: ' . $e->getMessage() . '</p>';
}

echo '<p style="color:red;font-weight:bold;">DELETE this file after use!</p>';
