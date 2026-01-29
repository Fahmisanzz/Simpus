<?php
namespace App\Helpers;


// Use Custom Code128 Generator
require_once __DIR__ . '/Code128.php';

use App\Helpers\Code128;
use Exception;

class BarcodeHelper
{

    /**
     * Generate barcode image and save to public/uploads/barcodes
     * 
     * @param string $code The value to encode (e.g., RM-202301-001)
     * @return string|false The relative path to the image or false on failure
     */
    public static function generate($code)
    {
        // Define directory
        $uploadDir = __DIR__ . '/../../public/uploads/barcodes/';

        // Create directory if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Sanitize code for filename
        $safeCode = preg_replace('/[^A-Za-z0-9\-_]/', '', $code);
        $filename = $safeCode . '.png';
        $filepath = $uploadDir . $filename;

        // If file already exists, return it (cache)
        // Uncomment if you want to skip regeneration
        // if (file_exists($filepath)) {
        //    return 'uploads/barcodes/' . $filename;
        // }

        try {
            // Initialize Code128 Object
            $barcodeObj = new Code128($code);

            // Get PNG Data
            // Width factor: 2, Height: 60, Color: Black
            $pngData = $barcodeObj->getPngData(2, 60, [0, 0, 0]);

            // Save to file
            if (file_put_contents($filepath, $pngData)) {
                return 'uploads/barcodes/' . $filename;
            } else {
                error_log("Failed to write barcode file: " . $filepath);
                return false;
            }
        } catch (Exception $e) {
            error_log("Barcode Generation Error: " . $e->getMessage());
            return false;
        }
    }
}
