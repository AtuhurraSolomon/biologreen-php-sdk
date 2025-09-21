<?php

namespace BioLogreen\Sdk;

use BioLogreen\Sdk\Dto\FaceAuthResponse;
use BioLogreen\Sdk\Dto\LoginRequest;
use BioLogreen\Sdk\Dto\SignupRequest;
use BioLogreen\Sdk\Exception\BioLogreenApiException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use InvalidArgumentException;
use JsonException;

/**
 * The main client for interacting with the BioLogreen API.
 * This class is the primary entry point for the SDK.
 */
final class BioLogreenClient
{
    private Client $httpClient;
    private string $apiKey;
    private string $baseUrl;

    /**
     * Creates a new instance of the BioLogreenClient.
     *
     * @param string $apiKey Your secret API key for authentication.
     * @param string $baseUrl The base URL for the API. Defaults to the production URL.
     * @param Client|null $httpClient An optional pre-configured Guzzle client for advanced use cases.
     */
    public function __construct(string $apiKey, string $baseUrl = 'https://api.biologreen.com/v1', Client $httpClient = null)
    {
        if (empty($apiKey)) {
            throw new InvalidArgumentException('API key cannot be empty.');
        }

        $this->apiKey = $apiKey;
        $this->baseUrl = $baseUrl;
        $this->httpClient = $httpClient ?? new Client(['http_errors' => false]); // http_errors: false gives us full control
    }

    /**
     * Registers a new user by their face.
     *
     * @param string $imagePath The local file path to the user's image.
     * @param array<string, mixed>|null $customFields An optional map of custom data to store with the user.
     * @return FaceAuthResponse
     * @throws BioLogreenApiException if the API returns an error.
     * @throws GuzzleException if a network error occurs.
     * @throws InvalidArgumentException if the image file does not exist.
     * @throws JsonException if the API response cannot be parsed.
     */
    public function signupWithFace(string $imagePath, ?array $customFields = null): FaceAuthResponse
    {
        $imageBase64 = $this->imageFileToBase64($imagePath);
        $requestBody = new SignupRequest($imageBase64, $customFields);
        return $this->post('/auth/signup-face', $requestBody);
    }

    /**
     * Authenticates an existing user by their face.
     *
     * @param string $imagePath The local file path to the user's image.
     * @return FaceAuthResponse
     * @throws BioLogreenApiException if the API returns an error (e.g., face not found).
     * @throws GuzzleException if a network error occurs.
     * @throws InvalidArgumentException if the image file does not exist.
     * @throws JsonException if the API response cannot be parsed.
     */
    public function loginWithFace(string $imagePath): FaceAuthResponse
    {
        $imageBase64 = $this->imageFileToBase64($imagePath);
        $requestBody = new LoginRequest($imageBase64);
        return $this->post('/auth/login-face', $requestBody);
    }

    /**
     * @param string $endpoint
     * @param LoginRequest|SignupRequest $body
     * @return FaceAuthResponse
     * @throws GuzzleException
     * @throws BioLogreenApiException
     * @throws JsonException
     */
    private function post(string $endpoint, $body): FaceAuthResponse
    {
        $response = $this->httpClient->post($this->baseUrl . $endpoint, [
            'headers' => [
                'X-API-KEY' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'json' => $body,
        ]);

        $statusCode = $response->getStatusCode();
        $responseBody = $response->getBody()->getContents();

        if ($statusCode >= 400) {
            $errorData = json_decode($responseBody, true);
            $detail = $errorData['detail'] ?? 'An unknown API error occurred.';
            throw new BioLogreenApiException($detail, $statusCode);
        }

        $data = json_decode($responseBody, true, 512, JSON_THROW_ON_ERROR);

        return new FaceAuthResponse(
            $data['user_id'],
            $data['is_new_user'],
            $data['custom_fields'] ?? null
        );
    }

    private function imageFileToBase64(string $imagePath): string
    {
        if (!file_exists($imagePath)) {
            throw new InvalidArgumentException("Image file not found at path: {$imagePath}");
        }
        $fileContents = file_get_contents($imagePath);
        return base64_encode($fileContents);
    }
}