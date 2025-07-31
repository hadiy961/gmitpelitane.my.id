<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\CustomVerifyEmail;

class ForceEmailVerificationForExistingUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:force-verification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email verification to existing users who haven\'t verified their email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Mencari user yang belum terverifikasi...');

        // Cari user yang belum terverifikasi email
        $unverifiedUsers = User::whereNull('email_verified_at')->get();

        if ($unverifiedUsers->count() === 0) {
            $this->info('✅ Semua user sudah terverifikasi!');
            return;
        }

        $this->info("📧 Ditemukan {$unverifiedUsers->count()} user yang belum terverifikasi.");

        $bar = $this->output->createProgressBar($unverifiedUsers->count());
        $bar->start();

        $sentCount = 0;

        foreach ($unverifiedUsers as $user) {
            try {
                // Kirim email verifikasi
                $user->notify(new CustomVerifyEmail);
                $sentCount++;

                $this->newLine();
                $this->info("✅ Email verifikasi dikirim ke: {$user->email}");

            } catch (\Exception $e) {
                $this->newLine();
                $this->error("❌ Gagal mengirim email ke {$user->email}: " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("📊 Summary:");
        $this->info("   - Total user belum terverifikasi: {$unverifiedUsers->count()}");
        $this->info("   - Email berhasil dikirim: {$sentCount}");
        $this->info("   - Email gagal dikirim: " . ($unverifiedUsers->count() - $sentCount));

        $this->newLine();
        $this->warn("⚠️  User yang belum terverifikasi tidak dapat login sampai mereka memverifikasi email.");
        $this->info("✅ Selesai!");
    }
}
