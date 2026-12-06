<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'code' => 'ICET',
                'name' => 'Institute of Computing, Engineering and Technology',
                'description' => 'Computing, engineering and technology programs.',
            ],
            [
                'code' => 'ITED',
                'name' => 'Institute of Teacher Education',
                'description' => 'Teacher education programs.',
            ],
            [
                'code' => 'IHS',
                'name' => 'Institute of Human Services',
                'description' => 'Human Services programs.',
            ],
            [
                'code' => 'IFMS',
                'name' => 'Institute of Fisheries and Marine Sciences',
                'description' => 'Fisheries and marine sciences programs.',
            ],
            [
                'code' => 'IBMG',
                'name' => 'Institute of Business Management and Governance',
                'description' => 'Business management and governance programs.',
            ],
            [
                'code' => 'IASDC',
                'name' => 'Institute of Agricultural Sciences and Development Communication',
                'description' => 'Agricultural sciences and development communication programs.',
            ],
        ];

        foreach ($departments as $department) {
            DB::table('departments')->updateOrInsert(
                ['code' => $department['code']],
                [
                    'name' => $department['name'],
                    'description' => $department['description'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
