<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\CustomVerifyEmail;

class TestVerificationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test-verification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test custom verification email template';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('🚀 Mengirim test verification email...');

            // Create dummy user for testing
            $testUser = new User([
                'name' => 'Test User',
                'email' => 'vedivediana@gmail.com',
            ]);
            $testUser->id = 999; // Dummy ID

            // Send verification email
            $testUser->notify(new CustomVerifyEmail);

            $this->info('✅ Template verification email berhasil dikirim ke vedivediana@gmail.com!');
            $this->info('📧 Silakan cek inbox email Anda untuk melihat template yang baru.');

        } catch (\Exception $e) {
            $this->error('❌ Error mengirim verification email: ' . $e->getMessage());
        }
    }
}
