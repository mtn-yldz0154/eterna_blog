<?php

namespace App\DDD\Application;

use App\DDD\Domain\IAuthRepository;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    private $authRepository;

    public function __construct(IAuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    public function login(string $emailOrPhone, string $password): array
    {
        $user = $this->authRepository->findUserByEmailOrPhone($emailOrPhone);

        if (!$user || !Hash::check($password, $user->password)) {
            return [
                'success' => false,
                'message' => 'Email/Telefon veya şifre hatalı',
            ];
        }

        if ($user->verified == 0) {
            $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $this->authRepository->sendVerificationCode($user, $code);

            return [
                'success' => false,
                'requiresVerification' => true,
                'userToken' => $user->userToken,
                'message' => 'Lütfen mailinize gelen doğrulama kodunu giriniz',
            ];
        }

        if ($user->status == 0) {
            return [
                'success' => false,
                'requiresAdminApproval' => true,
                'message' => 'Admin onaylanması gerekir. Onaylandığınızda mail bildirimi alacaksınız',
            ];
        }

        $token = $this->authRepository->createToken($user);
        $user->load('role');

        return [
            'success' => true,
            'user' => [
                'userToken' => $user->userToken,
                'name' => $user->name,
                'lastName' => $user->lastName,
                'email' => $user->email,
                'phone' => $user->phone,
                'username' => $user->username,
                'pp' => $user->pp,
                'roleToken' => $user->roleToken,
                'roleName' => $user->role ? $user->role->roleName : null,
            ],
            'token' => $token,
        ];
    }

    public function sendVerificationCode(string $userToken): array
    {
        $user = User::where('userToken', $userToken)->first();

        if (!$user) {
            throw new \Exception('Kullanıcı bulunamadı');
        }

        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->authRepository->sendVerificationCode($user, $code);

        return [
            'success' => true,
            'message' => 'Doğrulama kodu gönderildi',
        ];
    }

    public function verifyEmail(string $userToken, string $code): array
    {
        $user = User::where('userToken', $userToken)->first();

        if (!$user) {
            throw new \Exception('Kullanıcı bulunamadı');
        }

        if (!$this->authRepository->verifyCode($user, $code)) {
            return [
                'success' => false,
                'message' => 'Doğrulama kodu hatalı veya süresi dolmuş',
            ];
        }

        $verifiedUser = $this->authRepository->markAsVerified($user);
        $token = $this->authRepository->createToken($verifiedUser);
        $verifiedUser->load('role');

        return [
            'success' => true,
            'user' => [
                'userToken' => $verifiedUser->userToken,
                'name' => $verifiedUser->name,
                'lastName' => $verifiedUser->lastName,
                'email' => $verifiedUser->email,
                'phone' => $verifiedUser->phone,
                'username' => $verifiedUser->username,
                'pp' => $verifiedUser->pp,
                'roleToken' => $verifiedUser->roleToken,
                'roleName' => $verifiedUser->role ? $verifiedUser->role->roleName : null,
            ],
            'token' => $token,
        ];
    }

    public function register(array $data): array
    {
        $existingUserByEmail = $this->authRepository->findUserByEmail($data['email']);

        if ($existingUserByEmail) {
            throw new \Exception('Bu email adresi zaten kullanılıyor');
        }

        if (isset($data['phone']) && $data['phone']) {
            $existingUserByPhone = $this->authRepository->findUserByPhone($data['phone']);

            if ($existingUserByPhone) {
                throw new \Exception('Bu telefon numarası zaten kullanılıyor');
            }
        }

        $userType = $data['userType'] ?? 'user'; 
        
        if ($userType === 'writer') {
            $roleToken = $this->authRepository->getRoleTokenByRoleName('Writer');
            if (!$roleToken) {
                throw new \Exception('Writer rolü bulunamadı');
            }
            $data['roleToken'] = $roleToken;
            $data['status'] = 0; 
        } else {
            $roleToken = $this->authRepository->getRoleTokenByRoleName('User');
            if (!$roleToken) {
                throw new \Exception('User rolü bulunamadı');
            }
            $data['roleToken'] = $roleToken;
            $data['status'] = 1; 
        }

        $user = $this->authRepository->createUser($data);
        $user->load('role');

        return [
            'user' => [
                'userToken' => $user->userToken,
                'name' => $user->name,
                'lastName' => $user->lastName,
                'email' => $user->email,
                'phone' => $user->phone,
                'username' => $user->username,
                'pp' => $user->pp,
                'roleToken' => $user->roleToken,
                'roleName' => $user->role ? $user->role->roleName : null,
                'status' => $user->status,
                'verified' => $user->verified,
            ],
            'requiresVerification' => true,
            'message' => 'Kayıt başarılı. Lütfen mailinize gelen doğrulama kodunu giriniz',
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function updateProfile(User $user, array $data): array
    {
        if (isset($data['email']) && $data['email'] !== $user->email) {
            $existingUser = $this->authRepository->findUserByEmail($data['email']);
            if ($existingUser && $existingUser->userToken !== $user->userToken) {
                throw new \Exception('Bu email adresi zaten kullanılıyor');
            }
        }

        if (isset($data['username']) && $data['username'] !== $user->username) {
            $existingUser = User::where('username', $data['username'])
                ->where('userToken', '!=', $user->userToken)
                ->first();
            if ($existingUser) {
                throw new \Exception('Bu kullanıcı adı zaten kullanılıyor');
            }
        }

        if (isset($data['phone']) && $data['phone'] !== $user->phone) {
            $existingUser = $this->authRepository->findUserByPhone($data['phone']);
            if ($existingUser && $existingUser->userToken !== $user->userToken) {
                throw new \Exception('Bu telefon numarası zaten kullanılıyor');
            }
        }

        $updatedUser = $this->authRepository->updateProfile($user, $data);
        $updatedUser->load('role');

        return [
            'userToken' => $updatedUser->userToken,
            'name' => $updatedUser->name,
            'lastName' => $updatedUser->lastName,
            'email' => $updatedUser->email,
            'phone' => $updatedUser->phone,
            'username' => $updatedUser->username,
            'pp' => $updatedUser->pp,
            'roleToken' => $updatedUser->roleToken,
            'roleName' => $updatedUser->role ? $updatedUser->role->roleName : null,
        ];
    }

    public function updateProfilePicture(User $user, string $filename): array
    {
        $updatedUser = $this->authRepository->updateProfilePicture($user, $filename);
        $updatedUser->load('role');

        return [
            'userToken' => $updatedUser->userToken,
            'name' => $updatedUser->name,
            'lastName' => $updatedUser->lastName,
            'email' => $updatedUser->email,
            'phone' => $updatedUser->phone,
            'username' => $updatedUser->username,
            'pp' => $updatedUser->pp,
            'roleToken' => $updatedUser->roleToken,
            'roleName' => $updatedUser->role ? $updatedUser->role->roleName : null,
        ];
    }
}

