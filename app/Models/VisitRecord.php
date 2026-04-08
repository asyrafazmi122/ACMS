<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitRecord extends Model
{
    use HasFactory;

    // These fields must match your migration and form names
    protected $fillable = [
        'patient_id',
        'user_id',
        'findings',
        'diagnosis',
        'treatment',
    ];

    /**
     * Get the patient that owns the visit record.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the doctor (user) who created the record.
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}