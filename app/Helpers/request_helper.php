<?php

declare(strict_types=1);

use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

if (! function_exists('is_json_request')) {
    function is_json_request(RequestInterface $request): bool
    {
        $contentType = strtolower($request->getHeaderLine('Content-Type'));

        return str_contains($contentType, 'application/json');
    }
}

if (! function_exists('safe_request_json')) {
    /**
     * Decode JSON body without throwing when the body is empty or not JSON.
     *
     * @return array<string, mixed>|null
     */
    function safe_request_json(RequestInterface $request, bool $assoc = true): ?array
    {
        if (! is_json_request($request)) {
            return null;
        }

        $body = trim((string) $request->getBody());

        if ($body === '') {
            return null;
        }

        $decoded = json_decode($body, $assoc);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        return is_array($decoded) ? $decoded : null;
    }
}

if (! function_exists('request_input_data')) {
    /**
     * Input for validation: JSON body on API requests, otherwise POST fields.
     *
     * @return array<string, mixed>
     */
    function request_input_data(RequestInterface $request): array
    {
        $json = safe_request_json($request);

        if ($json !== null) {
            return $json;
        }

        if ($request instanceof IncomingRequest) {
            $post = $request->getPost();

            return is_array($post) ? $post : [];
        }

        return [];
    }
}
