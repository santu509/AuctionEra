<?php

namespace App\Models;

use App\Models\Admin\CategoryModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'seller_id',
        'category_id',
        'title',
        'description',
        'condition',
        'starting_price',
        'reserve_price',
        'current_price',
        'bid_increment',
        'start_time',
        'end_time',
        'status',
        'main_image',
        'image_1',
        'image_2',
        'image_3',
    ];

    protected function casts(): array
    {
        return [
            'starting_price' => 'decimal:2',
            'reserve_price'  => 'decimal:2',
            'current_price'  => 'decimal:2',
            'bid_increment'  => 'decimal:2',
            'start_time'     => 'datetime',
            'end_time'       => 'datetime',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryModel::class, 'category_id');
    }

    public function getMainImageUrlAttribute(): ?string
    {
        return $this->main_image ? Storage::disk('public')->url($this->main_image) : null;
    }

    public function getGalleryImagesAttribute(): array
    {
        $gallery = [];
        foreach (['image_1', 'image_2', 'image_3'] as $field) {
            if (!empty($this->$field)) {
                $gallery[] = Storage::disk('public')->url($this->$field);
            }
        }
        return $gallery;
    }

    public function isLive(): bool
    {
        return $this->status === 'ACTIVE'
            && now()->between($this->start_time, $this->end_time);
    }

    /**
     * Check if the auction is locked from Admin approval/rejection.
     */
    public function isLocked(): bool
    {
        if (in_array($this->status, ['SOLD', 'UNSOLD'])) {
            return true;
        }

        // Lock if the auction end_time has already passed
        if (now()->gte($this->end_time)) {
            return true;
        }

        // Lock if the auction is ACTIVE and has already started
        return $this->status === 'ACTIVE' && now()->gte($this->start_time);
    }
}