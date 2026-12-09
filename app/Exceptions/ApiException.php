<?php

namespace App\Exceptions;

use Exception;

/**
 * Error aturan bisnis, misalnya akun nonaktif atau stok kurang.
 * Bentuk JSON-nya diatur di bootstrap/app.php.
 */
class ApiException extends Exception
{
    public function __construct(
        public readonly int $status,
        public readonly string $errorCode,
        string $message,
    ) {
        parent::__construct($message);
    }

    public static function akunNonaktif(): self
    {
        return new self(403, 'ACCOUNT_INACTIVE', 'Akun Anda dinonaktifkan.');
    }
}
