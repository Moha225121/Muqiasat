<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            
            $table->string('project_name'); // اسم المشروع
            $table->decimal('completion_percentage', 5, 2)->default(0); // نسبة الانجاز (e.g., 99.99%)
            $table->decimal('area_allowance', 10, 2)->default(0); // علاوة المنطقة
            $table->decimal('other_allowances', 10, 2)->default(0); // علاوات أخرى
            $table->string('contractor'); // المقاول
            $table->decimal('total_contract_value', 15, 2)->default(0); // إجمالي قيم العقد
            $table->decimal('paid_amount', 15, 2)->default(0); // المسدد
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};