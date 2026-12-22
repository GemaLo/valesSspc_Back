<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            if ($user) {
                $this->logMovement(
                    movement: 'Falló el inicio de sesión',
                    userId: $user->getKey(),
                    affectedRecord: null
                );
            }

            return response()->json([
                'status' => false,
                'message' => 'Credenciales incorrectas',
            ], 401);
        }

        $isActive = (int) ($user->active ?? $user->getAttribute('ACTIVE') ?? 1);

        if ($isActive === 0) {
            $this->logMovement(
                movement: 'Usuario inactivo intentó iniciar sesión',
                userId: $user->getKey(),
                affectedRecord: $user->getKey()
            );

            return response()->json([
                'status' => false,
                'message' => 'Tu cuenta está inactiva. Contacta al administrador.',
            ], 403);
        }

        $mustChange = (int) ($user->must_change_password ?? $user->getAttribute('MUST_CHANGE_PASSWORD') ?? 1);
        if ($mustChange === 0) {
            $tempToken = $user->createToken('temp_password_token')->plainTextToken;

            $this->logMovement(
                movement: 'Inicio de sesión exitoso, requiere cambio de contraseña',
                userId: $user->getKey(),
                affectedRecord: $user->getKey()
            );

            return response()->json([
                'status' => true,
                'require_password_change' => true,
                'message' => 'Es necesario que cambies tu contraseña.',
                'access_token' => $tempToken,
                'user' => $user,
            ], 200);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        $this->logMovement(
            movement: 'Inicio de sesión exitoso',
            userId: $user->getKey(),
            affectedRecord: $user->getKey()
        );

        return response()->json([
            'status' => true,
            'message' => 'Bienvenido',
            'access_token' => $token,
            'user' => $user,
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6',
        ]);

        $user = $request->user();

        $user->password = Hash::make($request->password);
        $user->must_change_password = 1;
        $user->save();

        $this->logMovement(
            movement: 'PASSWORD_CHANGED',
            userId: $user->getKey(),
            affectedRecord: $user->getKey()
        );

        return response()->json([
            'status' => true,
            'message' => 'Contraseña actualizada correctamente',
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            $this->logMovement(
                movement: 'LOGOUT',
                userId: $user->getKey(),
                affectedRecord: $user->getKey()
            );
        }

        $user?->currentAccessToken()?->delete();

        return response()->json([
            'status' => true,
            'message' => 'Sesión cerrada correctamente',
        ]);
    }

    private function logMovement(string $movement, mixed $userId, mixed $affectedRecord = null): void
    {
        Movement::create([
            'MOVEMENT' => $movement,
            'ID_USER' => $userId,
            'FECHA_MOVIMIENTO' => now(),
            'REGISTRO_AFECTADO' => $affectedRecord,
        ]);
    }
}
