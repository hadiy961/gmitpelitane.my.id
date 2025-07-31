<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Notifications\CustomVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'photo',
        'phone',
        'birth_date',
        'birth_place',
        'gender',
        'address',
        'last_login_at',
        'email_verified_at',
        'email_otp',
        'email_otp_expires_at',
        'password_reset_otp',
        'password_reset_otp_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_otp',
        'password_reset_otp',
        'phone_otp',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_otp_expires_at' => 'datetime',
            'password_reset_otp_expires_at' => 'datetime',
            'last_login_at' => 'datetime',
            'birth_date' => 'date',
            'password' => 'hashed',
        ];
    }

    /**
     * Generate and save OTP for email verification
     */
    public function generateEmailOTP()
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->update([
            'email_otp' => $otp,
            'email_otp_expires_at' => now()->addMinutes(15), // OTP berlaku 15 menit
        ]);

        return $otp;
    }

    /**
     * Verify OTP for email verification
     */
    public function verifyEmailOTP($otp)
    {
        if ($this->email_otp === $otp && $this->email_otp_expires_at && $this->email_otp_expires_at->isFuture()) {
            $this->update([
                'email_verified_at' => now(),
                'email_otp' => null,
                'email_otp_expires_at' => null,
            ]);

            return true;
        }

        return false;
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $otp = $this->generateEmailOTP();
        $this->notify(new \App\Notifications\EmailOTPNotification($otp));
    }

    /**
     * Generate and save OTP for password reset
     */
    public function generatePasswordResetOTP()
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->update([
            'password_reset_otp' => $otp,
            'password_reset_otp_expires_at' => now()->addMinutes(15), // OTP berlaku 15 menit
        ]);

        return $otp;
    }

    /**
     * Verify OTP for password reset
     */
    public function verifyPasswordResetOTP($otp)
    {
        if ($this->password_reset_otp === $otp && $this->password_reset_otp_expires_at && $this->password_reset_otp_expires_at->isFuture()) {
            return true;
        }

        return false;
    }

    /**
     * Clear password reset OTP after successful reset
     */
    public function clearPasswordResetOTP()
    {
        $this->update([
            'password_reset_otp' => null,
            'password_reset_otp_expires_at' => null,
        ]);
    }

    /**
     * Get the photo URL
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    /**
     * Get age from birth date
     */
    public function getAgeAttribute()
    {
        if ($this->birth_date) {
            return $this->birth_date->diffInYears(now());
        }

        return null;
    }

    /**
     * Update last login time
     */
    public function updateLastLogin()
    {
        $this->update(['last_login_at' => now()]);
    }

    /**
     * Generate email change OTP
     */
    public function generateEmailChangeOTP($newEmail)
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->update([
            'email_otp' => $otp,
            'email_otp_expires_at' => now()->addMinutes(15),
        ]);

        // Store new email in session
        session(['new_email' => $newEmail]);

        return $otp;
    }

    /**
     * Verify email change OTP
     */
    public function verifyEmailChangeOTP($otp)
    {
        if ($this->email_otp === $otp && $this->email_otp_expires_at && $this->email_otp_expires_at->isFuture()) {
            $newEmail = session('new_email');

            if ($newEmail) {
                $this->update([
                    'email' => $newEmail,
                    'email_verified_at' => now(),
                    'email_otp' => null,
                    'email_otp_expires_at' => null,
                ]);

                session()->forget('new_email');
                return true;
            }
        }

        return false;
    }
}
