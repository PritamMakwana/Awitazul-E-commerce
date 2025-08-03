<?php

namespace App\Imports;

use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Modules\Catalog\Models\Product;


class ProductImport implements ToModel, WithHeadingRow
{

    /**
     * Maps a row from the imported Excel file to a Product model.
     * @param array $row The associative array representing a row from the Excel file.
     * @return \Illuminate\Database\Eloquent\Model|null A Product model instance if the row is valid; otherwise, null to skip the row.
     */
    public function model(array $row)
    {

        if (
            empty($row['title']) &&
            empty($row['description']) &&
            empty($row['regular_price']) &&
            empty($row['in_stock'])
        ) {
            return null;
        }

        $inStock = 0;
        if ($row['in_stock'] == "1") {
            $inStock = "1";
        } else {
            $inStock = "0";
        }

        return new Product([
            'title'            => $row['title'] ?? null,
            'slug'             => Str::slug($row['title'] ?? ''),
            'description'      => $row['description'] ?? null,
            'in_stock'         => $inStock,
            'sku'              => NULL,
            'category_id'      => NULL,
            'regular_price'    => $row['regular_price'] ?? 0.00,
            'tax_rate'         => $row['tax_rate'] ?? 0.00,
            'discount_price'   => $row['discount_price'] ?? 0.00,
            'price_includes_taxes' => "0",
            'thumbnail'        => NULL,
            'short_description' => $row['short_description'] ?? null,
            'meta_title'       => $row['meta_title'] ?? null,
            'meta_description' => $row['meta_description'] ?? null,
            'meta_keywords'    => $row['meta_keywords'] ?? null,
        ]);
    }
}
