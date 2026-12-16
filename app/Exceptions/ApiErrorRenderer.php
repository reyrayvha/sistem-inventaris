<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Menyeragamkan semua error di /api/* sesuai API Contract:
 * { "error": { "code", "message", "fields" } }
 */
class ApiErrorRenderer
{
    private const PESAN = [
        403 => ['FORBIDDEN', 'Anda tidak berhak melakukan aksi ini.'],
        404 => ['NOT_FOUND', 'Data tidak ditemukan.'],
        405 => ['METHOD_NOT_ALLOWED', 'Metode tidak didukung.'],
        419 => ['CSRF_MISMATCH', 'Token CSRF tidak cocok.'],
        429 => ['TOO_MANY_REQUESTS', 'Terlalu banyak percobaan. Coba lagi nanti.'],
    ];

    public function __invoke(Throwable $e, Request $request): ?JsonResponse
    {
        if (! $request->is('api/*')) {
            return null;
        }

        if ($e instanceof ApiException) {
            return $this->json($e->status, $e->errorCode, $e->getMessage());
        }

        if ($e instanceof ValidationException) {
            return $this->json(422, 'VALIDATION_ERROR', 'Data tidak valid.', $e->errors());
        }

        if ($e instanceof AuthenticationException) {
            return $this->json(401, 'UNAUTHENTICATED', 'Silakan login terlebih dahulu.');
        }

        // Laravel sudah mengubah "data tidak ada", "ditolak", dan CSRF menjadi HttpException.
        if ($e instanceof HttpExceptionInterface && isset(self::PESAN[$e->getStatusCode()])) {
            [$code, $message] = self::PESAN[$e->getStatusCode()];

            return $this->json($e->getStatusCode(), $code, $message, headers: $e->getHeaders());
        }

        // Saat debug, biarkan Laravel menampilkan detail error untuk developer.
        if (config('app.debug')) {
            return null;
        }

        // Error tak terduga: format tetap sama, tanpa membocorkan detail ke pengguna.
        $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;

        return $this->json($status, $status >= 500 ? 'SERVER_ERROR' : 'HTTP_ERROR', $status >= 500
            ? 'Terjadi kesalahan pada server. Coba lagi nanti.'
            : 'Permintaan tidak dapat diproses.');
    }

    private function json(int $status, string $code, string $message, ?array $fields = null, array $headers = []): JsonResponse
    {
        $error = ['code' => $code, 'message' => $message];

        if ($fields !== null) {
            $error['fields'] = $fields;
        }

        return response()->json(['error' => $error], $status, $headers);
    }
}
