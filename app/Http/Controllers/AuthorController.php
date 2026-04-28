<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    public function index(){
        $authors = Author::all();

    if ($authors->isEmpty()) {
        return response()->json([
            "success" => true,
            "message" => "Resource data not found!"
        ], 200);
    }

    return response()->json([
        "success" => true,
        "message" => "Get All Resources",
        "data" => $authors
    ], 200);
    }
    public function store(Request $request) {
        // 1.Validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'bio' => 'required|string'
        ]);

        // 2.Cek Error
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. Insert Data
        $author = Author::create([
            'name' => $request -> name,
            'bio' => $request -> bio,
        ]);

        //4.Response
        return response()->json([
            'success' => true,
            'message' => "Author added successfully!",
            'data' => $author
        ], 201);
    }

    public function show(string $id) {
    $author = Author::find($id);

    if (!$author) {
        return response()->json([
            'success' => false,
            'message' => 'Resource Not Found',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Get Detail Resource',
        'data' => $author
        ], 200);
    }

    public function update(string $id, Request $request) {
    // 1. Cari data
    $author = Author::find($id);

    if (!$author) {
        return response()->json([
            'success' => false,
            'message' => 'Resource Not Found',
        ], 404);
    }

    // 2. Validasi
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:100',
        'bio' => 'required|string'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()
        ], 422);
    }

    // 3. Update data
    $author->update([
        'name' => $request->name,
        'bio' => $request->bio,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Resource Updated Successfully!',
        'data' => $author
    ], 200);
}

    public function destroy(string $id) {
    $author = Author::find($id);

    if (!$author) {
        return response()->json([
            'success' => false,
            'message' => 'Resource Not Found',
        ], 404);
    }

    $author->delete();

    return response()->json([
        'success' => true,
        'message' => 'Delete Resource Successfully'
    ], 200);
}
    
}
