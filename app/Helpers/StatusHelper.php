<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;

class StatusHelper
{
    
    public static function changeStatus(
        string $modelClass,
        string $token,
        int $status,
        ?string $tokenColumn = null,
        string $statusColumn = 'status'
    ): ?Model {
        if (!class_exists($modelClass)) {
            throw new \Exception("Model sınıfı bulunamadı: {$modelClass}");
        }

        if ($tokenColumn === null) {
            $modelName = class_basename($modelClass);
            $tokenColumn = lcfirst($modelName) . 'Token';
        }

        $model = $modelClass::where($tokenColumn, $token)->first();

        if (!$model) {
            throw new \Exception("Kayıt bulunamadı: {$token}");
        }

        $model->$statusColumn = $status;
        $model->save();

        return $model;
    }

   
    public static function activate(
        string $modelClass,
        string $token,
        ?string $tokenColumn = null,
        string $statusColumn = 'status'
    ): ?Model {
        return self::changeStatus($modelClass, $token, 1, $tokenColumn, $statusColumn);
    }

   
    public static function deactivate(
        string $modelClass,
        string $token,
        ?string $tokenColumn = null,
        string $statusColumn = 'status'
    ): ?Model {
        return self::changeStatus($modelClass, $token, 0, $tokenColumn, $statusColumn);
    }
}
