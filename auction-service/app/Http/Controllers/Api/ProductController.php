<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Lấy danh sách tất cả sản phẩm.
     */
    public function index()
    {
        $products = Product::all();
        return response()->json($products);
    }

    /**
     * Lưu một sản phẩm mới vào database.
     */
    public function store(Request $request)
    {
        // Validate dữ liệu gửi lên
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'start_price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string|url',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Tạo sản phẩm
        $product = Product::create($request->all());

        return response()->json([
            'message' => 'Product created successfully!',
            'product' => $product
        ], 201);
    }
}