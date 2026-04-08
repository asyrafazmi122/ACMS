<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'ic_number',
        'employee_id',
        'phone_number', 
        'visit_date',
        'payment_method',
        'panel_name',
    ];

    public function prescriptions(): HasMany {
        return $this->hasMany(Prescription::class);
    }
}