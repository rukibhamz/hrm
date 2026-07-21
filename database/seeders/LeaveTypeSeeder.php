<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Casual Leave',
                'slug' => 'casual-leave',
                'days_allowed' => 12,
                'is_paid' => true,
            ],
            [
                'name' => 'Sick Leave',
                'slug' => 'sick-leave',
                'days_allowed' => 10,
                'is_paid' => true,
            ],
            [
                'name' => 'Annual Leave',
                'slug' => 'annual-leave',
                'days_allowed' => 15,
                'is_paid' => true,
            ],
            [
                'name' => 'Unpaid Leave',
                'slug' => 'unpaid-leave',
                'days_allowed' => 0,
                'is_paid' => false,
            ],
        ];

        foreach ($types as $type) {
            \App\Models\LeaveType::updateOrCreate(['slug' => $type['slug']], $type);
        }
    }
}
