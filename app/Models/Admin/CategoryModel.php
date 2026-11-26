<?php

namespace App\Models\Admin;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $fillable = [
        'name',
        'status',
        'description',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
