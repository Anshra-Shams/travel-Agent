<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_type_id',
        'category',
        'name',
        'price',
        'price_type',
        'duration',
        'description',
        'terms_conditions',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'float',
        'duration' => 'integer',
        'sort_order' => 'integer',
    ];

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }
}
