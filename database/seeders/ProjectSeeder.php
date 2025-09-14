<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project; // Import the Project model

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'project_name' => 'مشروع تطوير البنية التحتية',
            'completion_percentage' => 75.50,
            'area_allowance' => 15000.00,
            'other_allowances' => 5000.00,
            'contractor' => 'شركة الإنشاءات الحديثة',
            'total_contract_value' => 1500000.00,
            'paid_amount' => 1000000.00,
        ]);

        Project::create([
            'project_name' => 'توسعة المستشفى الإقليمي',
            'completion_percentage' => 30.25,
            'area_allowance' => 20000.00,
            'other_allowances' => 7500.00,
            'contractor' => 'مجموعة الفوزان',
            'total_contract_value' => 3200000.00,
            'paid_amount' => 800000.00,
        ]);

        Project::create([
            'project_name' => 'مجمع سكني جديد',
            'completion_percentage' => 95.00,
            'area_allowance' => 10000.00,
            'other_allowances' => 2000.00,
            'contractor' => 'شركة البناء والتعمير',
            'total_contract_value' => 2100000.00,
            'paid_amount' => 2050000.00,
        ]);
    }
}