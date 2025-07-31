<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('email');
            $table->string('phone')->nullable()->after('photo');
            $table->date('birth_date')->nullable()->after('phone');
            $table->enum('gender', ['L', 'P'])->nullable()->after('birth_date'); // L = Laki-laki, P = Perempuan
            $table->text('address')->nullable()->after('gender');
            $table->timestamp('last_login_at')->nullable()->after('address');
            $table->string('phone_otp')->nullable()->after('password_reset_otp_expires_at');
            $table->timestamp('phone_otp_expires_at')->nullable()->after('phone_otp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'photo',
                'phone',
                'birth_date',
                'gender',
                'address',
                'last_login_at',
                'phone_otp',
                'phone_otp_expires_at'
            ]);
        });
    }
};
