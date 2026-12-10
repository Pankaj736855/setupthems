<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::select(
            'id',
            'title',
            'slug',
            'parent_id',
            'packing_size',
            'type_case_lot',
            'display_img',
            'display_img_alt',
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
            'created_at',
            'updated_at'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Title',
            'Slug',
            'Parent ID',
            'Packing Size',
            'Type / Case Lot',
            'Display Image',
            'Display Image Alt',
            'Banner Image',
            'Banner Image Alt',
            'Status',
            'Status Tags',
            'Short Order',
            'Short Content',
            'Long Content',
            'Meta Title',
            'Meta Keyword',
            'Meta Description',
            'Head Codes',
            'Body Codes',
            'Redirect URL',
            'Redirect Type',
            'Created At',
            'Updated At'
        ];
    }
}