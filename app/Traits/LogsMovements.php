<?php

namespace App\Traits;

use App\Models\Movement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

trait LogsMovements
{
    protected function registrarMovimiento(string $movement, mixed $affectedRecord = null): void
    {
        try {
            $user = Auth::user();
            $userId = $user?->getKey()
                ?? $user?->id_user
                ?? $user?->idUser
                ?? $user?->ID_USER
                ?? Auth::id();

            Movement::create([
                'MOVEMENT' => $movement,
                'ID_USER' => $userId,
                'FECHA_MOVIMIENTO' => now(),
                'REGISTRO_AFECTADO' => $affectedRecord,
            ]);
        } catch (\Throwable $e) {
            Log::warning('No se pudo registrar movimiento en auditoría: ' . $e->getMessage(), [
                'movement' => $movement,
                'affected_record' => $affectedRecord,
            ]);
        }
    }
}
