<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentRequirement extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'visa' => 'Visa',
        'umrah_hajj' => 'Umrah / Hajj',
        'flight' => 'Flight Ticket',
        'hotel' => 'Hotel',
        'general' => 'General',
    ];

    protected $fillable = [
        'name',
        'category',
        'service_type_id',
        'is_mandatory',
        'description',
        'file_path',
        'original_filename',
        'status',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
    ];

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    /**
     * Human-readable label for the document category.
     */
    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst(str_replace('_', ' ', $this->category));
    }
}
