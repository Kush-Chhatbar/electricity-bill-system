<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BillImageController extends Controller
{
    /**
     * Upload an electricity bill image.
     *
     * @param Request $request
     * @return Response
     */
    public function upload(Request $request)
    {
        // Validate the uploaded file
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Store the image in the public storage
            $path = $file->storeAs('bills', $filename, 'public');

            return response()->json([
                'success' => true,
                'message' => 'Bill image uploaded successfully',
                'file_path' => $path,
                'url' => asset('storage/' . $path)
            ], 201);
        }

        return response()->json([
            'error' => 'No image file provided'
        ], 422);
    }

    /**
     * Retrieve a bill image by filename.
     *
     * @param string $filename
     * @return Response
     */
    public function retrieve($filename)
    {
        $filePath = storage_path('app/public/bills/' . $filename);
        
        if (!file_exists($filePath)) {
            return response()->json([
                'error' => 'Image not found'
            ], 404);
        }

        return response()->file($filePath);
    }

    /**
     * Delete a bill image.
     *
     * @param string $filename
     * @return Response
     */
    public function delete($filename)
    {
        $filePath = storage_path('app/public/bills/' . $filename);
        
        if (!file_exists($filePath)) {
            return response()->json([
                'error' => 'Image not found'
            ], 404);
        }

        unlink($filePath);

        return response()->json([
            'success' => true,
            'message' => 'Bill image deleted successfully'
        ]);
    }
}
