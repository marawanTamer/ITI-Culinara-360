<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Notifications\Notification;
use App\Models\User;

class SimpleNotification extends Notification { 
    public function via($notifiable) { 
        return ['database']; 
    } 
    public function toDatabase($notifiable) { 
        return ['message' => 'Low stock on Burger Buns', 'url' => '/manager/dashboard']; 
    } 
} 

$user = User::first();
if ($user) {
    $user->notify(new SimpleNotification());
    echo 'Notification sent!';
} else {
    echo 'No user found';
}
