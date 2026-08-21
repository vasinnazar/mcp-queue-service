<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Exceptions\ApiException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthService
{
    public function __construct(private readonly JwtService $jwt) {}

    /** @param array{name: string, email: string, password: string} $data */
    public function register(array $data): array
    {
        $user = User::create([
            ...$data,
            'roles' => [UserRole::USER->value],
            'is_guest' => false,
        ]);

        return $this->tokenData($user);
    }

    /** @param array{email: string, password: string} $credentials */
    public function login(array $credentials): array
    {
        $user = User::query()
            ->where('email', $credentials['email'])
            ->where('is_guest', false)
            ->first();

        if (! $user || ! Hash::check($credentials['password'], (string) $user->password)) {
            throw ApiException::unauthorized('The credentials are invalid.');
        }

        return $this->tokenData($user);
    }

    public function createGuest(?string $name): array
    {
        $user = User::create([
            'name' => $name ?? 'Guest '.Str::upper(Str::random(6)),
            'email' => null,
            'password' => null,
            'roles' => [UserRole::USER->value],
            'is_guest' => true,
            'guest_expires_at' => now()->addHours(24),
        ]);

        return $this->tokenData($user);
    }

    /** @return array<string, mixed> */
    private function tokenData(User $user): array
    {
        return [
            'accessToken' => $this->jwt->issue($user),
            'tokenType' => 'Bearer',
            'expiresIn' => $user->is_guest ? 86400 : config('jwt.ttl'),
            'user' => [
                'id' => $user->id,
                'displayName' => $user->name,
                'roles' => $user->roles,
                'isGuest' => $user->is_guest,
            ],
        ];
    }
}
