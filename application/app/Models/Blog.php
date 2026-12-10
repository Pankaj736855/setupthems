<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    public function children()
    {
        return $this->hasMany(Blog::class, 'parent_id')
                    ->with('children');
    }

    protected $fillable = [
        'title',
        'slug',
        'parent_id',
        'display_img',
        'display_img_alt',
        'date',
        'time',
        'bc_img',
        'bc_img_alt',
        'cat_status',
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
        'redirect_type',
        'assign_data'
    ];
}
