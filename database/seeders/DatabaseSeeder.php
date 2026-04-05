<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $depts = [
            ['code' => 'ER',     'label' => 'Emergency Room'],
            ['code' => 'OPD',    'label' => 'Out-Patient'],
            ['code' => 'Pedia',  'label' => 'Pediatrics'],
            ['code' => 'Cardio', 'label' => 'Cardiology'],
            ['code' => 'Ortho',  'label' => 'Orthopedics'],
            ['code' => 'Neuro',  'label' => 'Neurology'],
        ];
        DB::table('departments')->insert($depts);

        DB::table('statuses')->insert([
            ['name' => 'Waiting'],
            ['name' => 'In Progress'],
            ['name' => 'Served'],
            ['name' => 'Cancelled'],
        ]);

        \App\Models\User::create([
            'name'     => 'Admin',
            'email'    => 'admin@tenderushq.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $deptIds = DB::table('departments')->pluck('id');
        foreach ($deptIds as $id) {
            DB::table('queue_counters')->insert([
                'dept_id'    => $id,
                'counter'    => 0,
                'last_reset' => now()->toDateString(),
            ]);
        }
    }
}