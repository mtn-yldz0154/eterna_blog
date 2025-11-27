<?php

namespace App\DDD\Insfrastructure;

use App\DDD\Domain\IAuthRepository;
use App\Mail\OTPVerification;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthRepository implements IAuthRepository
{
    public function findUserByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findUserByPhone(string $phone): ?User
    {
        return User::where('phone', $phone)->first();
    }

    public function findUserByEmailOrPhone(string $emailOrPhone): ?User
    {
        return User::where('email', $emailOrPhone)
            ->orWhere('phone', $emailOrPhone)
            ->first();
    }

    public function getRoleTokenByRoleName(string $roleName): ?string
    {
        $role = UserRole::where('roleName', $roleName)->first();
        return $role ? $role->roleToken : null;
    }

    public function createUser(array $data): User
    {
        $user = User::create([
            'userToken' => Str::uuid(),
            'roleToken' => $data['roleToken'] ?? null,
            'name' => $data['name'],
            'lastName' => $data['lastName'] ?? null,
            'username' => $data['username'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'verified' => 0, 
            'status' => $data['status'] ?? 1,
        ]);

    
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->sendVerificationCode($user, $code);

        return $user;
    }

    public function createToken(User $user, string $tokenName = 'auth-token'): string
    {
        return $user->createToken($tokenName)->plainTextToken;
    }

    public function sendVerificationCode(User $user, string $code): bool
    {
      
        $user->verificationCode = $code;
        $user->verificationCodeExpiredAt = now()->addMinutes(15); 
        $user->save();

   
        try {
            Mail::to($user->email)->send(new OTPVerification($code));
            return true;
        } catch (\Exception $e) {
            \Log::error('Email gönderilemedi: ' . $e->getMessage());
            return true;
        }
    }

    public function verifyCode(User $user, string $code): bool
    {
        if (!$user->verificationCode || $user->verificationCode !== $code) {
            return false;
        }

        if ($user->verificationCodeExpiredAt && $user->verificationCodeExpiredAt->isPast()) {
            return false;
        }

        return true;
    }

    public function markAsVerified(User $user): User
    {
        $user->verified = 1;
        $user->verificationCode = null;
        $user->verificationCodeExpiredAt = null;
        $user->save();

        return $user;
    }

    public function updateProfile(User $user, array $data): User
    {
        if (isset($data['name'])) {
            $user->name = $data['name'];
        }
        if (isset($data['lastName'])) {
            $user->lastName = $data['lastName'];
        }
        if (isset($data['username'])) {
            $user->username = $data['username'];
        }
        if (isset($data['phone'])) {
            $user->phone = $data['phone'];
        }
        if (isset($data['email'])) {
            $user->email = $data['email'];
        }
        
        $user->save();
        return $user;
    }

    public function updateProfilePicture(User $user, string $filename): User
    {
        $user->pp = $filename;
        $user->save();
        return $user;
    }
}

