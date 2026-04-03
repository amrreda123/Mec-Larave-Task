<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class SendNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'app:send-notfication';
    // protected $signature = 'user:welcome {name}';
    protected $signature = 'notfication:send';
// php artisan user:welcome Ahmed

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'notfication dsend to users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // هنا هتكتب الكود اللي هيبعت الإشعارات
        // ممكن تستخدم Notification Facade أو أي طريقة تانية حسب اللي انت مفضلها
        // بنجيب الاسم اللي المستخدم كتبه
        // $name = $this->argument('name');

    // // بنطبع رسالة ملونة في التيرمينال
    // $this->info("Welcome to our app, " . $name . "!");
    // echo "------------------------------------\n";
    // echo "This is a notification sent to " . $name . ".\n";
    // $this->info("Notification sent successfully!");

    DB::table('users')->update(['name' => ' Reda']);
    $this->info("Notification sent successfully!");
    }
}
