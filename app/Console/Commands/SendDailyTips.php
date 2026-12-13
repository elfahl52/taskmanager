<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\DailyTip;
use App\Services\TipGenerator;
use Illuminate\Console\Command;

class SendDailyTips extends Command
{
    protected $signature = 'tips:send-daily';
    protected $description = 'إرسال نصائح يومية للمستخدمين';

    public function handle(): int
    {
        $tip = TipGenerator::getTipOfDay();
        
        User::all()->each(function ($user) use ($tip) {
            $user->notify(new DailyTip($tip));
        });

        $this->info("تم إرسال النصيحة اليومية لـ " . User::count() . " مستخدم");
        return self::SUCCESS;
    }
}