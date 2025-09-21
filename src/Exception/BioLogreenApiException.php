<?php

namespace BioLogreen\Sdk\Exception;

use Exception;
use Throwable;

/**
 * Represents a specific error returned from the BioLogreen API.
 * This is thrown when the API returns a non-successful status code (4xx or 5xx).
 */
final class BioLogreenApiException extends Exception
{
    private int $statusCode;

    /**
     * @param string $message The error message from the API.
     * @param int $statusCode The HTTP status code of the failed response.
     * @param Throwable|null $previous The previous throwable used for the exception chaining.
     */
    public function __construct(string $message = "", int $statusCode = 0, Throwable $previous = null)
    {
        $this->statusCode = $statusCode;
        parent::__construct($message, $statusCode, $previous);
    }

    /**
     * Gets the HTTP status code returned by the API.
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}