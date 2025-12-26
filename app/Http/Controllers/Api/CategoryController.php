<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Get all categories with product count
     */
    public function index()
    {
        try {
            // Get categories and count products for each
            $categories = DB::table('products')
                ->select('category', DB::raw('COUNT(*) as count'))
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->groupBy('category')
                ->get()
                ->map(function ($item) {
                    return [
                        'label' => $item->category,
                        'count' => $item->count,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $categories,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load categories: ' . $e->getMessage(),
            ], 500);
        }
    }
}
