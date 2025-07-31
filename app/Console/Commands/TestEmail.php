<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('🚀 Mengirim test email...');

            Mail::raw('Test email verification dari Laravel GMIT Pelita Kasih', function ($message) {
                $message->to('vedivediana@gmail.com')
                        ->subject('Test Email Verification - GMIT Pelita Kasih');
            });

            $this->info('✅ Email test berhasil dikirim ke vedivediana@gmail.com!');
            $this->info('📧 Silakan cek inbox email Anda.');

        } catch (\Exception $e) {
            $this->error('❌ Error mengirim email: ' . $e->getMessage());
        }
    }
}
