<?php

namespace BioLogreen\Sdk\Dto;

use JsonSerializable;

/**
 * Represents the JSON payload for a face login request.
 */
final class LoginRequest implements JsonSerializable
{
    private string $imageBase64;

    /**
     * @param string $imageBase64 The Base64 encoded image string.
     */
    public function __construct(string $imageBase64)
    {
        $this->imageBase64 = $imageBase64;
    }

    /**
     * Specifies the data which should be serialized to JSON.
     *
     * @return array<string, string>
     */
    public function jsonSerialize(): array
    {
        return [
            'image_base64' => $this->imageBase64,
        ];
    }
}