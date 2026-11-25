<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\VerifyOtpDTO;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Carbon;

final class LoginWithOtpAction
{
    /**
     * @throws AuthenticationException
     */
    public function handle(VerifyOtpDTO $dto): User
    {
        $user = User::query()->where('phone', $dto->phone)->first();

        if (! $user || ! $user->otp_code) {
            throw new AuthenticationException('کد تایید نامعتبر است، لطفا دوباره درخواست کد دهید.');
        }

        if (! hash_equals($user->otp_code, $dto->otpCode)) {
            throw new AuthenticationException('کد تایید اشتباه است.');
        }

        if ($user->otp_expires_at === null || Carbon::now()->greaterThan($user->otp_expires_at)) {
            throw new AuthenticationException('کد تایید منقضی شده است.');
        }

        $user->forceFill([
            'otp_code' => null,
            'otp_expires_at' => null,
            'phone_verified_at' => $user->phone_verified_at ?? Carbon::now(),
        ])->save();

        return $user;
    }
}
