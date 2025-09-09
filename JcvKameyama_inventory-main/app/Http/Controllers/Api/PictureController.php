<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Google\Cloud\Vision\V1\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Feature\Type;
use Illuminate\Support\Facades\Log;

class PictureController extends Controller
{
  public function processOcr(Request $request)
  {
    try {
      // Validate the request
      $request->validate([
        'image' => 'required|string'
      ]);

      // Get the base64 image data
      $imageData = $request->get('image');

      // Remove the data URL prefix if present
      $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);

      // Initialize Google Cloud Vision client
      $imageAnnotator = new ImageAnnotatorClient([
        'credentials' => storage_path('app/google-cloud-key.json')
      ]);

      $response = $imageAnnotator->documentTextDetection(base64_decode($imageData));
      $texts = $response->getTextAnnotations();

      Log::info('OCR response');
      Log::info(print_r($texts, true));
      $extractedText = '';
      if ($texts && count($texts) > 0) {
        $extractedText = $texts[0]->getDescription();
      }

      return response()->json([
        'success' => true,
        'text' => $extractedText
      ]);

    }
    catch (\Exception $e) {
      Log::error('OCR processing failed');
      Log::error($e->getMessage());
      return response()->json([
        'success' => false,
        'message' => 'OCR processing failed',
        'error' => $e->getMessage()
      ], 500);
    }
  }
}
