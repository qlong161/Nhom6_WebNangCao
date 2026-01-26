<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function getProductBySlug(string $slug): Product
    {
        return Product::where('slug', $slug)
            ->where('is_active', true) 
            ->firstOrFail();
    }
}
