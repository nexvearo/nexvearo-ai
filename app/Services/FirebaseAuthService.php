<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirebaseAuthService
{
    public function isConfigured(): bool
    {
        return filled(config('services.firebase.api_key'))
            && filled(config('services.firebase.auth_domain'))
            && filled(config('services.firebase.project_id'))
            && filled(config('services.firebase.app_id'));
    }

    /**
     * Verify a Firebase ID token against Google's Identity Toolkit API.
     *
     * @return array{uid: string, email: string, name: string, email_verified: bool}|null
     */
    public function verifyIdToken(string $idToken): ?array
    {
        $apiKey = (string) config('services.firebase.api_key');

        if ($apiKey === '' || blank($idToken)) {
            return null;
        }

        try {
            $response = Http::timeout(10)->post(
                "https://identitytoolkit.googleapis.com/v1/accounts:lookup?key={$apiKey}",
                ['idToken' => $idToken]
            );

            if (!$response->successful()) {
                Log::warning('Firebase ID token verification failed.', [
                    'status' => $response->status(),
                ]);

                return null;
            }

            $account = $response->json('users.0');
            if (!is_array($account) || empty($account['localId']) || empty($account['email'])) {
                return null;
            }

            return [
                'uid' => (string) $account['localId'],
                'email' => strtolower(trim((string) $account['email'])),
                'name' => trim((string) ($account['displayName'] ?? explode('@', (string) $account['email'])[0])),
                'email_verified' => (bool) ($account['emailVerified'] ?? false),
            ];
        } catch (\Throwable $e) {
            Log::warning('Firebase token lookup exception: ' . $e->getMessage());

            return null;
        }
    }
}
