<?php

namespace App\Http\Controllers;

use App\DDD\Application\AuthService;
use App\Helpers\FileHelper;
use App\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private $authService;
    private $fileHelper;

    public function __construct(AuthService $authService, FileHelper $fileHelper)
    {
        $this->authService = $authService;
        $this->fileHelper = $fileHelper;
    }

    public function login(Request $request)
    {
        try {
            $data = $request->validate([
                'emailOrPhone' => 'required|string',
                'password' => 'required|string|min:6',
            ], [
                'emailOrPhone.required' => 'Email veya telefon numarası gereklidir',
                'password.required' => 'Şifre gereklidir',
                'password.min' => 'Şifre en az 6 karakter olmalıdır',
            ]);

            $result = $this->authService->login($data['emailOrPhone'], $data['password']);
            
            if ($result['success']) {
                return ResponseHelper::successResponse([
                    'user' => $result['user'],
                    'token' => $result['token'],
                ], 'Giriş başarılı', 200);
            } else {
                if (isset($result['requiresVerification']) && $result['requiresVerification']) {
                    return ResponseHelper::errorResponse($result['message'], 200, [
                        'requiresVerification' => true,
                        'userToken' => $result['userToken'],
                    ]);
                }
                if (isset($result['requiresAdminApproval']) && $result['requiresAdminApproval']) {
                    return ResponseHelper::errorResponse($result['message'], 200, [
                        'requiresAdminApproval' => true,
                    ]);
                }
                return ResponseHelper::errorResponse($result['message'], 200, null);
            }
        } 
        
        catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Giriş başarısız');
        }
    }

    public function register(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'lastName' => 'nullable|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
                'username' => 'nullable|string|max:255|unique:users,username',
                'phone' => 'nullable|string|max:20|unique:users,phone',
                'userType' => 'required|in:writer,user',
            ], [
                'name.required' => 'Ad gereklidir',
                'email.required' => 'Email gereklidir',
                'email.email' => 'Geçerli bir email adresi giriniz',
                'email.unique' => 'Bu email adresi zaten kullanılıyor',
                'phone.unique' => 'Bu telefon numarası zaten kullanılıyor',
                'password.required' => 'Şifre gereklidir',
                'password.min' => 'Şifre en az 6 karakter olmalıdır',
                'password.confirmed' => 'Şifreler eşleşmiyor',
                'userType.required' => 'Kullanıcı tipi seçilmelidir',
                'userType.in' => 'Kullanıcı tipi yazar veya kullanıcı olmalıdır',
            ]);

            $result = $this->authService->register($data);

            if (isset($result['requiresVerification']) && $result['requiresVerification']) {
                return ResponseHelper::successResponse([
                    'user' => $result['user'],
                    'requiresVerification' => true,
                ], $result['message'], 201);
            }

            return ResponseHelper::successResponse($result, 'Kayıt başarılı', 201);
        } catch (ValidationException $e) {
            return ResponseHelper::errorResponse($e->getMessage(), 422, $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 400, 'Kayıt başarısız');
        }
    }

    public function logout(Request $request)
    {
        try {
            $this->authService->logout($request->user());

            return ResponseHelper::successResponse(null, 'Çıkış başarılı', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 400, 'Çıkış başarısız');
        }
    }

    public function sendVerificationCode(Request $request)
    {
        try {
          
            $data = $request->validate([
                'userToken' => 'required|string',
            ]);

            $result = $this->authService->sendVerificationCode($data['userToken']);
            return ResponseHelper::successResponse(null, $result['message'], 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Doğrulama kodu gönderilemedi');
        }
    }

    public function verifyEmail(Request $request)
    {
        try {
            $data = $request->validate([
                'userToken' => 'required|string',
                'code' => 'required|string|size:6',
            ]);

            $result = $this->authService->verifyEmail($data['userToken'], $data['code']);
            
            if ($result['success']) {
                return ResponseHelper::successResponse([
                    'user' => $result['user'],
                    'token' => $result['token'],
                ], 'Email başarıyla doğrulandı', 200);
            } else {
                return ResponseHelper::errorResponse($result['message'], 200, null);
            }
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 500, 'Doğrulama başarısız');
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'nullable|string|max:255',
                'lastName' => 'nullable|string|max:255',
                'username' => 'nullable|string|max:255',
                'email' => 'nullable|email',
                'phone' => 'nullable|string|max:20',
            ]);

            $user = $request->user();
            $result = $this->authService->updateProfile($user, $data);

            return ResponseHelper::successResponse($result, 'Profil başarıyla güncellendi', 200);
        } catch (ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 400, 'Profil güncellenemedi');
        }
    }

    public function updateProfilePicture(Request $request)
    {
        try {
            $request->validate([
                'pp' => 'required|file|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            $user = $request->user();
            $uploadResult = $this->fileHelper->uploadFile($request->file('pp'));
            
            if (!$uploadResult['filename']) {
                return ResponseHelper::errorResponse('Dosya yüklenemedi', 400);
            }

            $result = $this->authService->updateProfilePicture($user, $uploadResult['filename']);

            return ResponseHelper::successResponse($result, 'Profil fotoğrafı başarıyla güncellendi', 200);
        } catch (ValidationException $e) {
            return ResponseHelper::errorResponse('Validasyon hatası', 422, $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 400, 'Profil fotoğrafı güncellenemedi');
        }
    }

    public function me(Request $request)
    {
        try {
            $user = $request->user()->load('role');
            $role = $user->role;

            return ResponseHelper::successResponse([
                'userToken' => $user->userToken,
                'name' => $user->name,
                'lastName' => $user->lastName,
                'email' => $user->email,
                'phone' => $user->phone,
                'username' => $user->username,
                'pp' => $user->pp,
                'roleToken' => $user->roleToken,
                'roleName' => $role ? $role->roleName : null,
            ], 'Kullanıcı bilgileri', 200);
        } catch (\Exception $e) {
            return ResponseHelper::exceptionResponse($e, 401, 'Kullanıcı bilgileri alınamadı');
        }
    }
}

