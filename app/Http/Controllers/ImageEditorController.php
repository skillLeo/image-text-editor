<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImageEditorController extends Controller
{
    public function index()
    {
        return view('upload');
    }

    public function processUpload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        try {
            $image = $request->file('image');
            
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            
            $sanitizedName = preg_replace('/[^A-Za-z0-9\-]/', '-', $originalName);
            $sanitizedName = preg_replace('/-+/', '-', $sanitizedName);
            $sanitizedName = strtolower(trim($sanitizedName, '-'));
            
            $filename = time() . '_' . $sanitizedName . '.' . $extension;
            
            Storage::disk('public')->putFileAs('images', $image, $filename);
            
            return redirect()->route('editor', ['filename' => $filename]);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to upload image. Please try again.');
        }
    }

    public function editor($filename)
    {
        $filename = urldecode($filename);
        $imagePath = 'images/' . $filename;
        
        if (!Storage::disk('public')->exists($imagePath)) {
            abort(404, 'Image not found. Please upload the image again.');
        }

        $imageUrl = Storage::url($imagePath);
        
        return view('editor', [
            'filename' => $filename,
            'imageUrl' => $imageUrl
        ]);
    }

    public function detectText(Request $request)
    {
        $request->validate([
            'filename' => 'required|string'
        ]);

        try {
            $filename = urldecode($request->filename);
            $imagePath = storage_path('app/public/images/' . $filename);
            
            if (!file_exists($imagePath)) {
                return response()->json(['error' => 'Image not found'], 404);
            }

            $imageContent = file_get_contents($imagePath);
            $base64Image = base64_encode($imageContent);

            list($imageWidth, $imageHeight) = getimagesize($imagePath);

            $apiKey = config('services.google.vision_api_key') ?? env('GOOGLE_CLOUD_VISION_API_KEY');
            
            if (!$apiKey || empty(trim($apiKey))) {
                \Log::error('Google Cloud Vision API key not found.');
                return response()->json([
                    'error' => 'API key not configured',
                    'message' => 'Please set GOOGLE_CLOUD_VISION_API_KEY in your .env file'
                ], 500);
            }
            
            $url = "https://vision.googleapis.com/v1/images:annotate?key={$apiKey}";

            $payload = [
                'requests' => [
                    [
                        'image' => [
                            'content' => $base64Image
                        ],
                        'features' => [
                            [
                                'type' => 'TEXT_DETECTION',
                                'maxResults' => 50
                            ]
                        ]
                    ]
                ]
            ];

            $response = Http::timeout(30)->post($url, $payload);

            if (!$response->successful()) {
                return response()->json([
                    'error' => 'API request failed',
                    'details' => $response->json()
                ], 500);
            }

            $result = $response->json();
            
            if (isset($result['responses'][0]['error'])) {
                return response()->json([
                    'error' => 'Vision API error',
                    'details' => $result['responses'][0]['error']
                ], 500);
            }

            $textAnnotations = $result['responses'][0]['textAnnotations'] ?? [];
            
            if (empty($textAnnotations)) {
                return response()->json([
                    'success' => true,
                    'textBlocks' => [],
                    'message' => 'No text detected in image'
                ]);
            }

            // ===== FIXED: BETTER FONT SIZE ESTIMATION =====
            $textBlocks = [];
            for ($i = 1; $i < count($textAnnotations); $i++) {
                $annotation = $textAnnotations[$i];
                
                $vertices = $annotation['boundingPoly']['vertices'];
                
                $x = $vertices[0]['x'] ?? 0;
                $y = $vertices[0]['y'] ?? 0;
                $width = ($vertices[1]['x'] ?? 0) - $x;
                $height = ($vertices[2]['y'] ?? 0) - $y;
                
                // IMPROVED: Use 0.95 multiplier instead of 0.8 for more accurate size
                // This makes the detected font size closer to the original
                $fontSize = max(12, min(120, round($height * 0.95)));
                
                $textBlocks[] = [
                    'id' => 'text_' . $i,
                    'text' => $annotation['description'],
                    'x' => $x,
                    'y' => $y,
                    'width' => max(1, $width),
                    'height' => max(1, $height),
                    'fontSize' => $fontSize,
                    'fontFamily' => 'Arial',
                    'color' => null, // Frontend will detect actual color
                ];
            }

            return response()->json([
                'success' => true,
                'textBlocks' => $textBlocks,
                'imageWidth' => $imageWidth,
                'imageHeight' => $imageHeight
            ]);

        } catch (\Exception $e) {
            \Log::error('Text detection failed', [
                'message' => $e->getMessage()
            ]);
            
            return response()->json([
                'error' => 'Failed to detect text',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function download(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
            'filename' => 'required|string'
        ]);

        try {
            $imageData = $request->image;
            $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            $imageData = base64_decode($imageData);

            $originalFilename = pathinfo($request->filename, PATHINFO_FILENAME);
            $extension = pathinfo($request->filename, PATHINFO_EXTENSION);
            $newFilename = $originalFilename . '_edited.' . $extension;

            return response($imageData)
                ->header('Content-Type', 'image/' . $extension)
                ->header('Content-Disposition', 'attachment; filename="' . $newFilename . '"');

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to download image',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}