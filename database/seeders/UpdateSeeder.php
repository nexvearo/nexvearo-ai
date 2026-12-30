<?php

namespace Database\Seeders;

use App\Models\ComputePool;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Strictly idempotent update-based seeder.
 * Safe to invoke manually via GitHub Actions workflow_dispatch or /_deploy.
 * Never overwrites customized passwords or creates duplicate records.
 */
class UpdateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@nexvearo.com'],
            [
                'name' => 'Yathurshan Nirojan',
                'password' => Hash::make('Nexvearo@2026'),
                'role' => 'admin',
                'department' => 'Executive & Infrastructure',
                'job_title' => 'Founder & Infrastructure Admin',
                'is_active' => true,
            ]
        );

        $manager = User::firstOrCreate(
            ['email' => 'manager@nexvearo.com'],
            [
                'name' => 'Kavindi Perera',
                'password' => Hash::make('Nexvearo@2026'),
                'role' => 'manager',
                'department' => 'Cloud Operations',
                'job_title' => 'Cloud Operations Manager',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'engineer@nexvearo.com'],
            [
                'name' => 'Roshan Silva',
                'password' => Hash::make('Nexvearo@2026'),
                'role' => 'engineer',
                'department' => 'Foundation Models',
                'job_title' => 'Senior AI Infrastructure Engineer',
                'is_active' => true,
            ]
        );

        $pools = [
            ['POOL-TRN-01', 'Training-Prod', 'nv-us-west-cluster-01', 'production', 'Foundation Models', 'San Francisco, USA', 24, $admin->id],
            ['POOL-INF-02', 'Inference-US', 'nv-us-west-cluster-02', 'production', 'AI Platform APIs', 'San Francisco, USA', 16, $manager->id],
            ['POOL-RES-03', 'Research-SL', 'nv-lk-cmb-cluster-01', 'research', 'Vision R&D', 'Colombo 04, Sri Lanka', 16, $manager->id],
            ['POOL-STG-04', 'Staging-Eval', 'nv-lk-cmb-cluster-02', 'staging', 'QA & Benchmarks', 'Colombo 04, Sri Lanka', 12, $manager->id],
        ];

        foreach ($pools as [$code, $name, $cluster, $env, $dept, $region, $limit, $mgrId]) {
            ComputePool::firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'cluster_name' => $cluster,
                    'environment' => $env,
                    'department' => $dept,
                    'region' => $region,
                    'capacity_limit' => $limit,
                    'manager_id' => $mgrId,
                    'status' => 'active',
                ]
            );
        }
    }
}
