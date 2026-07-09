<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    // السماح بالحقول التالية للتعبئة الجماعية
    protected $fillable = [
        'title',
        'recipient_name',
        'address_line_1',
        'address_line_2',
        'governorate',
        'district',
        'city',
        'phone',
        'landmark',
        'notes',
        'is_default',
    ];

    // العلاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}