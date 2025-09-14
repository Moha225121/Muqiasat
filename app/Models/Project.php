<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_name',
        'completion_percentage',
        'area_allowance',
        'other_allowances',
        'contractor',
        'total_contract_value',
        'paid_amount',
    ];
}