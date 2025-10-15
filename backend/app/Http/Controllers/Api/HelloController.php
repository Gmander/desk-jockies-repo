<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Hello from Laravel API!',
            'timestamp' => now()->toDateTimeString(),
            'status' => 'success'
        ]);
    }

    public function show(string $id)
    {
        return response()->json([
            'message' => 'Item details',
            'id' => $id,
            'data' => [
                'name' => 'Sample Item ' . $id,
                'description' => 'This is a sample item from Laravel backend'
            ]
        ]);
    }
}
