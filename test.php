<?php

// This is the most important line: it loads all the libraries and your SDK classes.
require_once __DIR__ . '/vendor/autoload.php';

use BioLogreen\Sdk\BioLogreenClient;
use BioLogreen\Sdk\Exception\BioLogreenApiException;
use GuzzleHttp\Exception\GuzzleException;

echo "--- Bio-Logreen PHP SDK Test ---\n";

// --- Configuration ---
// IMPORTANT: Replace these placeholders with your actual data
$apiKey = 'sk_live_58042be58ab24be1a2a5e844cb8aff2a';
// For simplicity, place your image in the main biologreen-php-sdk folder
$imagePath = __DIR__ . '/face.jpeg'; 
$baseUrl = 'http://localhost:8000/v1';

try {
    // 1. Initialize the client
    echo "Initializing client...\n";
    $client = new BioLogreenClient($apiKey, $baseUrl);

    // 2. Check if the image file exists
    if (!file_exists($imagePath)) {
        throw new \Exception("Test image not found at: " . $imagePath);
    }
    echo "Image found successfully.\n";

    // 3. Attempt to sign up the user
    echo "\nAttempting to SIGN UP user...\n";
    $signupResponse = $client->signupWithFace($imagePath);

    echo "\n--- SIGNUP SUCCEEDED! ---\n";
    echo "  User ID: " . $signupResponse->getUserId() . "\n";
    echo "  Is New User: " . ($signupResponse->isNewUser() ? "Yes" : "No") . "\n";

} catch (BioLogreenApiException $e) {
    echo "\n!!! API ERROR: " . $e->getMessage() . " (Status Code: " . $e->getStatusCode() . ")\n";
    exit(1);
} catch (GuzzleException $e) {
    echo "\n!!! NETWORK ERROR: Could not connect to the server. Is the Docker container running?\n";
    echo "  " . $e->getMessage() . "\n";
    exit(1);
} catch (\Exception $e) {
    echo "\n!!! UNEXPECTED ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nTest completed successfully.\n";