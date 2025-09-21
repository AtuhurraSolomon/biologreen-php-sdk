<?php

namespace BioLogreen\Sdk\Dto;

use JsonSerializable;

/**
 * Represents the JSON payload for a face signup request.
 * This object will be serialized and sent as the body of the POST request.
 * Implements JsonSerializable to control the output format.
 */
final class SignupRequest implements JsonSerializable
{
    private string $imageBase64;
    private ?array $customFields;

    /**
     * @param string $imageBase64 The Base64 encoded image string.
     * @param array<string, mixed>|null $customFields Optional custom data for the user.
     */
    public function __construct(string $imageBase64, ?array $customFields)
    {
        $this->imageBase64 = $imageBase64;
        $this->customFields = $customFields;
    }

    /**
     * Specifies the data which should be serialized to JSON.
     *
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        $data = [
            'image_base64' => $this->imageBase64,
        ];

        if ($this->customFields !== null) {
            $data['custom_fields'] = $this->customFields;
        }

        return $data;
    }
}