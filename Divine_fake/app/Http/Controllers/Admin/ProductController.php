<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image',
            'banner'      => 'nullable|image',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['name']);

        // Upload IMAGE -> public/image/Products
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();

            $image->move(
                public_path('image/Products'),
                $imageName
            );

            $data['image'] = 'image/Products/'.$imageName;
        }

        // Upload BANNER -> public/image/Products/Banners
        if ($request->hasFile('banner')) {
            $banner = $request->file('banner');
            $bannerName = time().'_'.uniqid().'.'.$banner->getClientOriginalExtension();

            $banner->move(
                public_path('image/Products/Banners'),
                $bannerName
            );

            $data['banner'] = 'image/Products/Banners/'.$bannerName;
        }

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Thêm sản phẩm thành công');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image',
            'banner'      => 'nullable|image',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['name']);

        // Update IMAGE
        if ($request->hasFile('image')) {
            // Xoá ảnh cũ
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            $image = $request->file('image');
            $imageName = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();

            $image->move(
                public_path('image/Products'),
                $imageName
            );

            $data['image'] = 'image/Products/'.$imageName;
        }

        // Update BANNER
        if ($request->hasFile('banner')) {
            if ($product->banner && file_exists(public_path($product->banner))) {
                unlink(public_path($product->banner));
            }

            $banner = $request->file('banner');
            $bannerName = time().'_'.uniqid().'.'.$banner->getClientOriginalExtension();

            $banner->move(
                public_path('image/Products/Banners'),
                $bannerName
            );

            $data['banner'] = 'image/Products/Banners/'.$bannerName;
        }

        $product->update($data);

        return back()->with('success', 'Cập nhật thành công');
    }

    public function destroy(Product $product)
    {
        // Xoá file khi xoá product
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        if ($product->banner && file_exists(public_path($product->banner))) {
            unlink(public_path($product->banner));
        }

        $product->delete();

        return back()->with('success', 'Đã xoá sản phẩm');
    }
}
