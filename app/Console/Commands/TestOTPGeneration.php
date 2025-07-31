<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\EmailOTPNotification;

class TestOTPGeneration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:otp';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test OTP generation and verification';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Testing OTP Generation...');

        // Cari user dengan email vedivediana@gmail.com atau user yang belum verified
        $user = User::where('email', 'vedivediana@gmail.com')->first();

        if (!$user) {
            $user = User::where('email_verified_at', null)->first();
        }

        if (!$user) {
            $this->error('❌ No users found, creating test user...');
            // Create test user
            $user = User::create([
                'name' => 'Test User',
                'email' => 'vedivediana@gmail.com',
                'password' => bcrypt('password'),
                'email_verified_at' => null
            ]);
        }

        // Reset verification status untuk testing
        $user->email_verified_at = null;
        $user->save();

        $this->info("📧 Testing with user: {$user->email}");
        $this->info("📅 Current email_verified_at: " . ($user->email_verified_at ?? 'null'));

        // Generate OTP
        $otp = $user->generateEmailOTP();
        $this->info("🔐 Generated OTP: {$otp}");

        // Refresh user data from database
        $user->refresh();

        $this->info("💾 Stored in database:");
        $this->info("   - email_otp: {$user->email_otp}");
        $this->info("   - email_otp_expires_at: {$user->email_otp_expires_at}");
        $this->info("   - email_verified_at: " . ($user->email_verified_at ?? 'null'));

        // Test email sending
        $this->info("📬 Testing email notification...");
        try {
            $user->notify(new EmailOTPNotification($otp));
            $this->info("✅ Email verification OTP sent successfully to {$user->email}!");
        } catch (\Exception $e) {
            $this->error("❌ Email notification failed: " . $e->getMessage());
        }

        // Test verification with fresh instance
        $this->info("🧪 Testing verification...");

        // Get fresh user instance from database
        $freshUser = User::find($user->id);
        $result = $freshUser->verifyEmailOTP($otp);

        if ($result) {
            $this->info("✅ OTP verification successful!");
        } else {
            $this->error("❌ OTP verification failed!");
        }

        // Refresh and check final state
        $freshUser->refresh();
        $this->info("📊 Final state:");
        $this->info("   - email_verified_at: " . ($freshUser->email_verified_at ?? 'null'));
        $this->info("   - email_otp: " . ($freshUser->email_otp ?? 'null'));
        $this->info("   - email_otp_expires_at: " . ($freshUser->email_otp_expires_at ?? 'null'));

        // Test hasVerifiedEmail method
        $this->info("📧 hasVerifiedEmail() result: " . ($freshUser->hasVerifiedEmail() ? 'true' : 'false'));
    }
}
