<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\PasswordResetOTPNotification;

class TestPasswordResetOTP extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:password-reset-otp';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test password reset OTP generation and verification';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Testing Password Reset OTP...');

        // Cari user untuk test
        $user = User::first();

        if (!$user) {
            $this->error('❌ No users found in database');
            return;
        }

        $this->info("📧 Testing with user: {$user->email}");

        // Generate OTP
        $otp = $user->generatePasswordResetOTP();
        $this->info("🔐 Generated Password Reset OTP: {$otp}");

        // Refresh user data from database
        $user->refresh();

        $this->info("💾 Stored in database:");
        $this->info("   - password_reset_otp: {$user->password_reset_otp}");
        $this->info("   - password_reset_otp_expires_at: {$user->password_reset_otp_expires_at}");

        // Test verification
        $this->info("🧪 Testing verification...");

        $result = $user->verifyPasswordResetOTP($otp);

        if ($result) {
            $this->info("✅ Password Reset OTP verification successful!");
        } else {
            $this->error("❌ Password Reset OTP verification failed!");
        }

        // Test email sending
        $this->info("📬 Testing email notification...");
        try {
            $user->notify(new PasswordResetOTPNotification($otp));
            $this->info("✅ Email notification sent successfully!");
        } catch (\Exception $e) {
            $this->error("❌ Email notification failed: " . $e->getMessage());
        }

        // Clear OTP after test
        $user->clearPasswordResetOTP();
        $this->info("🗑️ Test OTP cleared");
    }
}
