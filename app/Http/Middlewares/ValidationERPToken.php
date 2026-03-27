<?php

namespace App\Http\Middlewares;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/** ERP Validate Token*/
class ValidationERPToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $payload   = $request->header('X-ERP-Payload');
        $signature = $request->header('X-ERP-Signature');
        $domain    = $request->header('X-ERP-Domain');

        if (! $payload || ! $signature || ! $domain) {
            $missing = array_filter([
                !$payload   ? 'X-ERP-Payload'   : null,
                !$signature ? 'X-ERP-Signature' : null,
                !$domain    ? 'X-ERP-Domain'    : null,
            ]);

            Log::warning('[VALIDATION | ERP | TOKEN] Header tidak lengkap.', [
                'missing' => array_values($missing),
                'ip'      => $request->ip(),
                'url'     => $request->fullUrl(),
            ]);

            return $this->unauthorized('Header ERP tidak lengkap: ' . implode(', ', $missing));
        }

        $allowedDomain = config('erp.allowed_domain');

        if ($domain !== $allowedDomain) {
            Log::warning('[ValidateERPToken] Domain tidak diizinkan.', [
                'received' => $domain,
                'expected' => $allowedDomain,
                'ip'       => $request->ip(),
            ]);

            return $this->unauthorized('Domain tidak diizinkan.');
        }

        // ── STEP 3: Validasi HMAC-SHA256 Signature ────────────────────────────
        $secret      = config('erp.shared_secret');
        $expectedSig = hash_hmac('sha256', $payload, $secret);

        // Gunakan hash_equals untuk mencegah timing attack
        if (! hash_equals($expectedSig, $signature)) {
            Log::warning('[ValidateERPToken] Signature tidak valid.', [
                'domain' => $domain,
                'ip'     => $request->ip(),
            ]);

            return $this->unauthorized('Signature tidak valid.');
        }

        // ── STEP 4: Decode Payload ────────────────────────────────────────────
        $json = base64_decode($payload, strict: true);

        if ($json === false) {
            return $this->unauthorized('Payload Base64 tidak valid.');
        }

        $data = json_decode($json, associative: true);

        if (! is_array($data)) {
            return $this->unauthorized('Payload JSON tidak valid.');
        }

        // ── STEP 5: Validasi Field Wajib di Payload ───────────────────────────
        $required = ['user_id', 'email', 'roles', 'permissions', 'domain', 'expires_at'];

        foreach ($required as $field) {
            if (! array_key_exists($field, $data)) {
                return $this->unauthorized("Field '{$field}' tidak ditemukan dalam payload.");
            }
        }

        // ── STEP 6: Cek Expiry ────────────────────────────────────────────────
        if (time() > (int) $data['expires_at']) {
            Log::info('[ValidateERPToken] Token kadaluarsa.', [
                'user_id'    => $data['user_id'] ?? null,
                'expired_at' => date('Y-m-d H:i:s', $data['expires_at']),
            ]);

            return $this->unauthorized('Token sudah kadaluarsa.', 401);
        }

        // ── STEP 7: Inject Data ERP ke Request ───────────────────────────────
        // Tersedia via $request->get('_erp_user') di Controller
        $request->merge(['_erp_user' => $data]);

        // Atau via $request->attributes (tidak bisa di-overwrite dari luar)
        $request->attributes->set('erp_user_id',     (int)   ($data['user_id']     ?? 0));
        $request->attributes->set('erp_name',                 $data['name']         ?? '');
        $request->attributes->set('erp_email',                $data['email']        ?? '');
        $request->attributes->set('erp_roles',        (array) ($data['roles']       ?? []));
        $request->attributes->set('erp_permissions',  (array) ($data['permissions'] ?? []));
        $request->attributes->set('erp_domain',               $data['domain']       ?? '');

        // Opsional: log audit setiap request
        Log::debug('[ValidateERPToken] Request valid.', [
            'user_id' => $data['user_id'],
            'email'   => $data['email'],
            'url'     => $request->fullUrl(),
            'method'  => $request->method(),
        ]);

        return $next($request);
    }

    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Kembalikan response 401 Unauthorized dengan format JSON standar.
     */
    private function unauthorized(string $message, int $code = 401): Response
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'code'    => $code,
        ], $code);
    }
}

 