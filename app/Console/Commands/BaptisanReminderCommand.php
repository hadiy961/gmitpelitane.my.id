<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PembaptisanKudus;
use App\Notifications\BaptisanNotification;
use Carbon\Carbon;

class BaptisanReminderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'baptisan:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send baptisan reminder notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $threeDaysFromNow = Carbon::now()->addDays(3)->toDateString();

        $upcomingBaptisan = PembaptisanKudus::with('user')
            ->where('tanggal_baptisan', $threeDaysFromNow)
            ->where('status', 'disetujui')
            ->whereHas('user', function($query) {
                $query->whereNotNull('email');
            })
            ->get();

        $sent = 0;
        foreach ($upcomingBaptisan as $baptisan) {
            try {
                $baptisan->user->notify(new BaptisanNotification($baptisan, 'reminder'));
                $sent++;
            } catch (\Exception $e) {
                $this->error("Failed to send reminder for {$baptisan->nama_lengkap}: {$e->getMessage()}");
            }
        }

        $this->info("Reminder notifications sent for {$sent} baptisan.");

        return 0;
    }
}
