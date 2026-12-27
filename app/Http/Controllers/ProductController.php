<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    private function products()
    {
        return [
            ['id' => 1, 'name' => 'عود ملكي', 'price' => 120, 'category' => 'عربي', 'description' => 'عطر عود فاخر يدوم طويلا', 'image' => 'https://placehold.co/300x200?text=Oud'],
            ['id' => 2, 'name' => 'مسك أبيض', 'price' => 45, 'category' => 'عربي', 'description' => 'مسك ناعم برائحة نظيفة', 'image' => 'https://placehold.co/300x200?text=Musk'],
            ['id' => 3, 'name' => 'عنبر شرقي', 'price' => 150, 'category' => 'شرقي', 'description' => 'عنبر دافئ مناسب للسهرات', 'image' => 'https://placehold.co/300x200?text=Amber'],
            ['id' => 4, 'name' => 'ورد فرنسي', 'price' => 90, 'category' => 'فرنسي', 'description' => 'ورد رقيق برائحة منعشة', 'image' => 'https://placehold.co/300x200?text=Rose'],
            ['id' => 5, 'name' => 'ياسمين', 'price' => 40, 'category' => 'فرنسي', 'description' => 'ياسمين خفيف للاستخدام اليومي', 'image' => 'https://placehold.co/300x200?text=Jasmine'],
            ['id' => 6, 'name' => 'بخور فاخر', 'price' => 200, 'category' => 'شرقي', 'description' => 'بخور فاخر للمناسبات', 'image' => 'https://placehold.co/300x200?text=Bakhoor'],
        ];
    }

    public function index()
    {
        $products = $this->products();
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = collect($this->products())->firstWhere('id', $id);

        if (!$product) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }
}