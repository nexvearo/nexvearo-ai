<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class DeployHookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $expected = (string) config('services.deploy.token');

        if ($expected === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Deploy hook token is not configured on this server.',
            ], 503);
        }

        $provided = (string) ($request->header('X-Deploy-Token') ?? $request->bearerToken() ?? '');

        if ($provided === '' || !hash_equals($expected, $provided)) {
            return response()->json([
                'ok' => false,
                'message' => 'Unauthorized deploy request.',
            ], 403);
        }

        $allowedSeeders = config('services.deploy.allowed_seeders', ['UpdateSeeder']);

        $validated = $request->validate([
            'action' => ['nullable', Rule::in(['post_deploy', 'migrate', 'clear_cache', 'seed', 'storage_link'])],
            'seeder' => ['nullable', Rule::in($allowedSeeders)],
        ]);

        $action = $validated['action'] ?? 'post_deploy';
        $seeder = $validated['seeder'] ?? 'UpdateSeeder';

        $commands = match ($action) {
            'migrate' => [
                ['migrate', ['--force' => true]],
            ],
            'clear_cache' => [
                ['optimize:clear', []],
            ],
            'seed' => [
                ['db:seed', ['--class' => "Database\\Seeders\\{$seeder}", '--force' => true]],
            ],
            'storage_link' => [
                ['storage:link', []],
            ],
            default => [
                ['migrate', ['--force' => true]],
                ['optimize:clear', []],
            ],
        };

        $results = [];
        $allOk = true;

        foreach ($commands as [$cmd, $params]) {
            try {
                $exitCode = Artisan::call($cmd, $params);
                $output = trim(Artisan::output());
                $results[] = [
                    'command' => $cmd,
                    'exit_code' => $exitCode,
                    'output' => $output,
                ];
                if ($exitCode !== 0) {
                    $allOk = false;
                }
            } catch (\Throwable $e) {
                $allOk = false;
                $results[] = [
                    'command' => $cmd,
                    'exit_code' => 1,
                    'output' => $e->getMessage(),
                ];
            }
        }

        Log::info('Deploy hook executed', [
            'action' => $action,
            'seeder' => $action === 'seed' ? $seeder : null,
            'ok' => $allOk,
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'ok' => $allOk,
            'action' => $action,
            'results' => $results,
            'timestamp' => now()->toIso8601String(),
        ], $allOk ? 200 : 500);
    }
}
