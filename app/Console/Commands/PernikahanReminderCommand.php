<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pernikahan;
use App\Notifications\PernikahanNotification;
use Carbon\Carbon;

class PernikahanReminderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pernikahan:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder notifications for upcoming pernikahan';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for upcoming pernikahan to send reminders...');

        // Ambil data pernikahan yang disetujui dan tanggal pernikahan dalam 7 hari ke depan
        $upcomingPernikahan = Pernikahan::where('status', 'disetujui')
            ->whereDate('tanggal_pernikahan', '>=', Carbon::now())
            ->whereDate('tanggal_pernikahan', '<=', Carbon::now()->addDays(7))
            ->with('user')
            ->get();

        $reminderCount = 0;

        foreach ($upcomingPernikahan as $pernikahan) {
            if ($pernikahan->user && $pernikahan->user->email) {
                try {
                    $pernikahan->user->notify(new PernikahanNotification($pernikahan, 'reminder'));
                    $reminderCount++;

                    $this->line("Reminder sent to: {$pernikahan->user->email} for pernikahan on {$pernikahan->tanggal_pernikahan->format('d-m-Y')}");
                } catch (\Exception $e) {
                    $this->error("Failed to send reminder to {$pernikahan->user->email}: " . $e->getMessage());
                }
            }
        }

        $this->info("Total reminders sent: {$reminderCount}");
        $this->info('Pernikahan reminder command completed.');

        return Command::SUCCESS;
    }
}
