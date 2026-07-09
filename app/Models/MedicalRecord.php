<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = ['user_id', 'file_path', 'file_data_mime', 'file_data', 'original_name', 'verified',
                           'blood_type', 'hemoglobin', 'blood_pressure', 'weight', 'exam_date', 'doctor_name',
                           'extraction_status', 'extraction_notes'];

    protected $casts = [
        'verified'  => 'boolean',
        'exam_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
