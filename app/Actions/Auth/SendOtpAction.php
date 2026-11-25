<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\SendOtpDTO;
use App\Models\User;
use Illuminate\Support\Carbon;

final class SendOtpAction
{
    /**
     * در صورت نبودن کاربر با این شماره، یک کاربر جدید (بدون رمز) ساخته می‌شود
     * تا بتواند صرفا با OTP وارد شود. بعدا می‌تواند name و last_name را تکمیل کند.
     */
    public function handle(SendOtpDTO $dto): User
    {
        $user = User::query()->firstOrCreate(
            ['phone' => $dto->phone],
            ['name' => '', 'last_name' => '']
        );

        $otpCode = (string) random_int(100000, 999999);

        $user->forceFill([
            'otp_code' => $otpCode,
            'otp_expires_at' => Carbon::now()->addMinutes(2),
        ])->save();

        // TODO: اینجا کد otp باید از طریق پیامک برای کاربر ارسال شود، مثلا:
        // SmsService::send($user->phone, "کد تایید شما: {$otpCode}");

        return $user;
    }
}
