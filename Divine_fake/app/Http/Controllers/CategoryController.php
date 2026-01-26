<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService){
        $this->categoryService = $categoryService;
    }

    public function show(string $slug){
        $category = $this->categoryService->getCategoryBySlug($slug);
        return view('category.show', compact('category'));
    }
}
