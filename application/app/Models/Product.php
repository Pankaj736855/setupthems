<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function children()
    {
        return $this->hasMany(Product::class, 'parent_id')
                    ->with('children');
    }

    public function productImages()
    {
        return $this->hasMany(
            ProductImage::class,
            'product_id'
        )->orderBy(
            'short_order',
            'ASC'
        );
    }

    public function categories()
    {
        return $this->belongsToMany(
            Category::class,
            'product_categories',
            'product_id',
            'category_id'
        );
    }

    protected $fillable = [
        'title',
        'slug',
        'parent_id',
        'display_img',
        'display_img_alt',
        'bc_img',
        'bc_img_alt',
        'cat_status',
        'packing_size',
        'type_case_lot',
        'status_tags',
        'short_order',
        'short_content',
        'long_content',
        'meta_title',
        'meta_keyword',
        'meta_desc',
        'head_codes',
        'body_codes',
        'redirect_url',
        'redirect_type'
    ];
}
