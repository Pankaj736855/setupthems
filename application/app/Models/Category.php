<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')
                    ->with('children');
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
        'status_tags',
        'short_order',
        'header_status',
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
