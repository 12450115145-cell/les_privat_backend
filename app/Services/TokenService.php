<?php

namespace App\Services;

use App\Models\User;
use Laravel\Sanctum\NewAccessToken;

class TokenService
{
    /**
     * Buat token API baru untuk user.
     * Plain token hanya dikembalikan sekali; di database disimpan hash SHA-256.
     */
    public function create(User $user, string $deviceName = 'api'): NewAccessToken
    {
        $user->tokens()->delete();

        $expiresAt = $this->expirationMinutes()
            ? now()->addMinutes($this->expirationMinutes())
            : null;

        return $user->createToken($deviceName, ['*'], $expiresAt);
    }

    /**
     * Cabut token yang sedang dipakai pada request ini.
     */
    public function revokeCurrent(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    /**
     * Cabut semua token milik user.
     */
    public function revokeAll(User $user): void
    {
        $user->tokens()->delete();
    }

    private function expirationMinutes(): ?int
    {
        $minutes = config('sanctum.expiration');

        return $minutes !== null ? (int) $minutes : null;
    }
}
