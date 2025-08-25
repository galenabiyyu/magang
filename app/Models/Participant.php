<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'mentor_id',
        'type', // ✅ Tambahan field
        'name',
        'email',
        'gender',
        'start_date',
        'end_date',
        'school_or_university'
    ];

    public function mentor()
    {
        return $this->belongsTo(Mentor::class);
    }
}
