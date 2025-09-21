<?php

namespace BioLogreen\Sdk\Dto;

/**
 * Represents the successful JSON response from the BioLogreen API.
 * This is an immutable data object.
 */
final class FaceAuthResponse
{
    private int $userId;
    private bool $isNewUser;
    private ?array $customFields;

    /**
     * @param int $userId The unique ID of the end-user.
     * @param bool $isNewUser Indicates if the user was newly created.
     * @param array<string, mixed>|null $customFields A map of custom fields.
     */
    public function __construct(int $userId, bool $isNewUser, ?array $customFields)
    {
        $this->userId = $userId;
        $this->isNewUser = $isNewUser;
        $this->customFields = $customFields;
    }

    /**
     * Gets the unique ID of the end-user.
     */
    public function getUserId(): int
    {
        return $this->userId;
    }

    /**
     * Checks if the user was newly created during this API call.
     */
    public function isNewUser(): bool
    {
        return $this->isNewUser;
    }

    /**
     * Gets the dictionary of custom fields associated with the user.
     *
     * @return array<string, mixed>|null
     */
    public function getCustomFields(): ?array
    {
        return $this->customFields;
    }
}