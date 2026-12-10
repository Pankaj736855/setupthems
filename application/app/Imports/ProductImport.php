<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ProductImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        // Blank row skip
        if (
            empty(trim($row['title'] ?? '')) ||
            empty(trim($row['slug'] ?? ''))
        ) {
            return null;
        }

        // Duplicate slug skip
        if (
            Product::where(
                'slug',
                trim($row['slug'])
            )->exists()
        ) {
            return null;
        }

        return new Product([

            'title'            => trim($row['title'] ?? ''),
            'slug'             => trim($row['slug'] ?? ''),
            'parent_id'        => $row['parent_id'] ?? 0,
            'packing_size'     => $row['packing_size'] ?? '',
            'type_case_lot'    => $row['type_case_lot'] ?? '',
            'display_img'      => $row['display_image'] ?? '',
            'display_img_alt'  => $row['display_image_alt'] ?? '',
            'bc_img'           => $row['banner_image'] ?? '',
            'bc_img_alt'       => $row['banner_image_alt'] ?? '',
            'cat_status'       => $row['status'] ?? 1,
            'status_tags'      => $row['status_tags'] ?? '',
            'short_order'      => $row['short_order'] ?? 0,
            'short_content'    => $row['short_content'] ?? '',
            'long_content'     => $row['long_content'] ?? '',
            'meta_title'       => $row['meta_title'] ?? '',
            'meta_keyword'     => $row['meta_keyword'] ?? '',
            'meta_desc'        => $row['meta_description'] ?? '',
            'head_codes'       => $row['head_codes'] ?? '',
            'body_codes'       => $row['body_codes'] ?? '',
            'redirect_url'     => $row['redirect_url'] ?? '',
            'redirect_type'    => $row['redirect_type'] ?? '',
        ]);
    }
}