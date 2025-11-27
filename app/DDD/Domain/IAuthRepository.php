<?php

namespace App\DDD\Domain;

use App\Models\User;

interface IAuthRepository
{
    public function findUserByEmail(string $email): ?User;
    public function findUserByPhone(string $phone): ?User;
    public function findUserByEmailOrPhone(string $emailOrPhone): ?User;
    public function getRoleTokenByRoleName(string $roleName): ?string;
    public function createUser(array $data): User;
    public function createToken(User $user, string $tokenName = 'auth-token'): string;
    public function sendVerificationCode(User $user, string $code): bool;
    public function verifyCode(User $user, string $code): bool;
    public function markAsVerified(User $user): User;
    public function updateProfile(User $user, array $data): User;
    public function updateProfilePicture(User $user, string $filename): User;
}

