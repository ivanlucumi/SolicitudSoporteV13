<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Auth\Passwords\DatabaseTokenRepository;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Support\Facades\Log;

class CompatibleDatabaseTokenRepository extends DatabaseTokenRepository
{
    /**
     * Primary table (e.g. password_reset_tokens in Laravel 13).
     *
     * @var string
     */
    protected $primaryTable;

    /**
     * Secondary fallback table (e.g. password_resets in Laravel 8.5).
     *
     * @var string
     */
    protected $secondaryTable = 'password_resets';

    /**
     * Create a new compatible token repository instance.
     */
    public function __construct(
        ConnectionInterface $connection,
        Hasher $hasher,
        string $table,
        #[\SensitiveParameter] string $hashKey,
        int $expires = 3600,
        int $throttle = 0
    ) {
        parent::__construct($connection, $hasher, $table, $hashKey, $expires, $throttle);
        $this->primaryTable = $table;
    }

    /**
     * Create a new token for the given user.
     * Stores in primary table and also syncs to secondary table for cross-version compatibility.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @return string
     */
    public function create(CanResetPasswordContract $user)
    {
        $email = $user->getEmailForPasswordReset();
        $this->deleteExistingAcrossTables($user);

        $token = $this->createNewToken();

        $payload = $this->getPayload($email, $token);

        // 1. Guardar en tabla primaria (ej. password_reset_tokens)
        try {
            $this->getTable()->insert($payload);
        } catch (\Throwable $e) {
            Log::warning("CompatibleTokenRepo: No se pudo insertar en {$this->primaryTable}: " . $e->getMessage());
        }

        // 2. Sincronizar en tabla secundaria (ej. password_resets de Laravel 8.5)
        if ($this->secondaryTable !== $this->primaryTable) {
            try {
                $this->getConnection()->table($this->secondaryTable)->insert($payload);
            } catch (\Throwable $e) {
                // Silenciar si la tabla secundaria no existe aún
            }
        }

        return $token;
    }

    /**
     * Determine if a token record exists and is valid across both Laravel 13 and Laravel 8.5 tables.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $token
     * @return bool
     */
    public function exists(CanResetPasswordContract $user, #[\SensitiveParameter] $token)
    {
        $email = $user->getEmailForPasswordReset();

        // 1. Verificar en tabla primaria
        try {
            $record = (array) $this->getTable()->where('email', $email)->first();
            if ($record && ! $this->tokenExpired($record['created_at']) && $this->hasher->check($token, $record['token'])) {
                return true;
            }
        } catch (\Throwable $e) {
            Log::info("CompatibleTokenRepo: Falló consulta en {$this->primaryTable}, probando tabla secundaria.");
        }

        // 2. Verificar en tabla secundaria (password_resets de Laravel 8.5)
        if ($this->secondaryTable !== $this->primaryTable) {
            try {
                $record = (array) $this->getConnection()->table($this->secondaryTable)->where('email', $email)->first();
                if ($record && ! $this->tokenExpired($record['created_at']) && $this->hasher->check($token, $record['token'])) {
                    return true;
                }
            } catch (\Throwable $e) {
                // Tabla no existe
            }
        }

        return false;
    }

    /**
     * Determine if the given user recently created a password reset token.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @return bool
     */
    public function recentlyCreatedToken(CanResetPasswordContract $user)
    {
        $email = $user->getEmailForPasswordReset();

        try {
            $record = (array) $this->getTable()->where('email', $email)->first();
            if ($record && $this->tokenRecentlyCreated($record['created_at'])) {
                return true;
            }
        } catch (\Throwable $e) {
        }

        if ($this->secondaryTable !== $this->primaryTable) {
            try {
                $record = (array) $this->getConnection()->table($this->secondaryTable)->where('email', $email)->first();
                if ($record && $this->tokenRecentlyCreated($record['created_at'])) {
                    return true;
                }
            } catch (\Throwable $e) {
            }
        }

        return false;
    }

    /**
     * Delete a token record by user across all tables.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @return void
     */
    public function delete(CanResetPasswordContract $user)
    {
        $this->deleteExistingAcrossTables($user);
    }

    /**
     * Delete all existing reset tokens from all tables.
     */
    protected function deleteExistingAcrossTables(CanResetPasswordContract $user): void
    {
        $email = $user->getEmailForPasswordReset();

        try {
            $this->getTable()->where('email', $email)->delete();
        } catch (\Throwable $e) {
        }

        if ($this->secondaryTable !== $this->primaryTable) {
            try {
                $this->getConnection()->table($this->secondaryTable)->where('email', $email)->delete();
            } catch (\Throwable $e) {
            }
        }
    }

    /**
     * Delete expired tokens across both tables.
     *
     * @return void
     */
    public function deleteExpired()
    {
        $expiredAt = Carbon::now()->subSeconds($this->expires);

        try {
            $this->getTable()->where('created_at', '<', $expiredAt)->delete();
        } catch (\Throwable $e) {
        }

        if ($this->secondaryTable !== $this->primaryTable) {
            try {
                $this->getConnection()->table($this->secondaryTable)->where('created_at', '<', $expiredAt)->delete();
            } catch (\Throwable $e) {
            }
        }
    }
}
