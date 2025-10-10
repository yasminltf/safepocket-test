<?php

namespace App\Traits;

use App\Models\User;
use App\Models\Translation;

trait MessageHelper
{
    /**
     * Get a localized message for a user
     *
     * @param User|null $user The user to get the locale from
     * @param string $key The message key
     * @param array $replacements Optional replacements for placeholders
     * @return string The localized message
     */
    protected function getMessage(User $user = null, string $key, array $replacements = []): string
    {
        $locale = $user?->locale ?? 'en';
        
        return $this->getMessageFromLocale($locale, $key, $replacements);
    }

    protected function getMessageFromLocale(string $locale, string $key, array $replacements = []): string
    {
        // Try to get the message from the Translation model
        $message = Translation::get($locale, "messages.{$key}");
        
        if (!$message) {
            // Fallback to English if translation not found
            $message = Translation::get('en', "messages.{$key}");
        }
        
        if (!$message) {
            // Final fallback to key itself
            return $key;
        }
        
        // Replace placeholders
        foreach ($replacements as $placeholder => $value) {
            $message = str_replace("{{$placeholder}}", $value, $message);
        }
        
        return $message;
    }
    
    /**
     * Get a success message for a user
     *
     * @param User|null $user The user to get the locale from
     * @param string $key The message key
     * @param array $replacements Optional replacements for placeholders
     * @return array JSON response array with success message
     */
    protected function successMessage(User $user = null, string $key, array $replacements = []): array
    {
        $locale = $user?->locale ?? 'en';
        return [
            'success' => true,
            'message' => $this->getMessageFromLocale($locale, $key, $replacements)
        ];
    }

    protected function successMessageFromLocale(string $locale, string $key, array $replacements = []): array
    {
        return [
            'success' => true,
            'message' => $this->getMessageFromLocale($locale, $key, $replacements)
        ];
    }
    
    /**
     * Get an error message for a user
     *
     * @param User|null $user The user to get the locale from
     * @param string $key The message key
     * @param array $replacements Optional replacements for placeholders
     * @return array JSON response array with error message
     */
    protected function errorMessage(User $user = null, string $key, array $replacements = []): array
    {
        $locale = $user?->locale ?? 'en';
        return [
            'success' => false,
            'message' => $this->getMessageFromLocale($locale, $key, $replacements)
        ];
    }

    protected function errorMessageFromLocale(string $locale, string $key, array $replacements = []): array
    {
        return [
            'success' => false,
            'message' => $this->getMessageFromLocale($locale, $key, $replacements)
        ];
    }
    
    /**
     * Get a validation error message for a user
     *
     * @param User|null $user The user to get the locale from
     * @param string $key The message key
     * @param array $errors Optional validation errors
     * @param array $replacements Optional replacements for placeholders
     * @return array JSON response array with validation error message
     */
    protected function validationErrorMessage(User $user = null, string $key, array $errors = [], array $replacements = []): array
    {
        $locale = $user?->locale ?? 'en';
        return [
            'success' => false,
            'message' => $this->getMessageFromLocale($locale, $key, $replacements),
            'errors' => $errors
        ];
    }

    protected function validationErrorMessageFromLocale(string $locale, string $key, array $errors = [], array $replacements = []): array
    {
        return [
            'success' => false,
            'message' => $this->getMessageFromLocale($locale, $key, $replacements),
            'errors' => $errors
        ];
    }
    
    /**
     * Get a JSON response with localized message
     *
     * @param User|null $user The user to get the locale from
     * @param string $key The message key
     * @param array $replacements Optional replacements for placeholders
     * @param int $status HTTP status code
     * @param bool $isSuccess Whether this is a success message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function jsonMessage(User $user = null, string $key, array $replacements = [], int $status = 200, bool $isSuccess = true): \Illuminate\Http\JsonResponse
    {
        $data = $isSuccess 
            ? $this->successMessage($user, $key, $replacements)
            : $this->errorMessage($user, $key, $replacements);
            
        return response()->json($data, $status);
    }

    protected function jsonMessageFromLocale(string $locale, string $key, array $replacements = [], int $status = 200, bool $isSuccess = true): \Illuminate\Http\JsonResponse
    {
        $data = $isSuccess 
            ? $this->successMessageFromLocale($locale, $key, $replacements)
            : $this->errorMessageFromLocale($locale, $key, $replacements);
        return response()->json($data, $status);
    }
    
    /**
     * Get a JSON response with validation error
     *
     * @param User|null $user The user to get the locale from
     * @param string $key The message key
     * @param array $errors Validation errors
     * @param array $replacements Optional replacements for placeholders
     * @param int $status HTTP status code
     * @return \Illuminate\Http\JsonResponse
     */
    protected function jsonValidationMessage(User $user = null, string $key, array $errors = [], array $replacements = [], int $status = 422): \Illuminate\Http\JsonResponse
    {
        $data = $this->validationErrorMessage($user, $key, $errors, $replacements);
        return response()->json($data, $status);
    }

    protected function jsonValidationMessageFromLocale(string $locale, string $key, array $errors = [], array $replacements = [], int $status = 422): \Illuminate\Http\JsonResponse
    {
        $data = $this->validationErrorMessageFromLocale($locale, $key, $errors, $replacements);
        return response()->json($data, $status);
    }
}
