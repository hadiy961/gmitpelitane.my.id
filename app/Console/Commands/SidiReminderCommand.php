<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PeneguhanSidi;
use App\Notifications\SidiNotification;
use Carbon\Carbon;

class SidiReminderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sidi:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder notifications for upcoming peneguhan sidi';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for upcoming peneguhan sidi to send reminders...');

        // Ambil data peneguhan sidi yang disetujui dan tanggal sidi dalam 7 hari ke depan
        $upcomingSidi = PeneguhanSidi::where('status', 'disetujui')
            ->whereDate('tanggal_sidi', '>=', Carbon::now())
            ->whereDate('tanggal_sidi', '<=', Carbon::now()->addDays(7))
            ->with('user')
            ->get();

        $reminderCount = 0;

        foreach ($upcomingSidi as $sidi) {
            if ($sidi->user && $sidi->user->email) {
                try {
                    $sidi->user->notify(new SidiNotification($sidi, 'reminder'));
                    $reminderCount++;

                    $this->line("Reminder sent to: {$sidi->user->email} for peneguhan sidi on {$sidi->tanggal_sidi->format('d-m-Y')}");
                } catch (\Exception $e) {
                    $this->error("Failed to send reminder to {$sidi->user->email}: " . $e->getMessage());
                }
            }
        }

        $this->info("Total reminders sent: {$reminderCount}");
        $this->info('Peneguhan sidi reminder command completed.');

        return Command::SUCCESS;
    }
}
