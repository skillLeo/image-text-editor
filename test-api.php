<?php

require __DIR__.'/vendor/autoload.php';

use Illuminate\Support\Facades\Http;

// Load Laravel
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🔍 Testing Google Cloud Vision API...\n\n";

// Get API key from config
$apiKey = config('services.google.vision_api_key');

if (empty($apiKey)) {
    echo "❌ ERROR: API key not found in config!\n";
    echo "Please check your .env file.\n";
    exit(1);
}

echo "✅ API Key found: " . substr($apiKey, 0, 20) . "...\n\n";

// Create a simple test image with text
$testImage = imagecreatetruecolor(200, 100);
$white = imagecolorallocate($testImage, 255, 255, 255);
$black = imagecolorallocate($testImage, 0, 0, 0);
imagefill($testImage, 0, 0, $white);
imagestring($testImage, 5, 50, 40, 'TEST', $black);

// Save test image
$testPath = storage_path('app/test_image.png');
imagepng($testImage, $testPath);
imagedestroy($testImage);

echo "📝 Created test image at: $testPath\n\n";

// Encode to base64
$imageContent = base64_encode(file_get_contents($testPath));

// Call Google Cloud Vision API
$url = "https://vision.googleapis.com/v1/images:annotate?key={$apiKey}";

echo "📡 Calling Google Cloud Vision API...\n\n";

try {
    $response = Http::timeout(30)->post($url, [
        'requests' => [
            [
                'image' => [
                    'content' => $imageContent
                ],
                'features' => [
                    [
                        'type' => 'TEXT_DETECTION',
                        'maxResults' => 10
                    ]
                ]
            ]
        ]
    ]);

    if ($response->successful()) {
        $result = $response->json();
        
        echo "✅ API Response received!\n\n";
        echo "Full Response:\n";
        echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
        
        if (isset($result['responses'][0]['textAnnotations'])) {
            echo "✅ SUCCESS! Text detection is working!\n";
            echo "Detected text: " . $result['responses'][0]['textAnnotations'][0]['description'] . "\n";
        } elseif (isset($result['responses'][0]['error'])) {
            echo "❌ API Error: " . json_encode($result['responses'][0]['error']) . "\n";
        } else {
            echo "⚠️ No text detected (this is okay for test image)\n";
        }
    } else {
        echo "❌ API Request Failed!\n";
        echo "Status Code: " . $response->status() . "\n";
        echo "Response: " . $response->body() . "\n";
    }
} catch (Exception $e) {
    echo "❌ Exception occurred: " . $e->getMessage() . "\n";
}

// Cleanup
unlink($testPath);
echo "\n🧹 Cleaned up test image\n";