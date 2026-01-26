<?php
namespace App\Services;
use App\Models\Category;

class CategoryService{
    public function getCategoryBySlug(string $slug): Category{
        return Category::where('slug', $slug)
            ->with('products')
            ->firstOrFail();
    }
}