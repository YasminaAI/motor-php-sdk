<?php

namespace Yasminaai\EmbedSessions;

use Psr\Http\Client\ClientInterface;
use Yasminaai\Core\Client\RawClient;
use Yasminaai\EmbedSessions\Requests\PostEmbedSessionsRequest;
use Yasminaai\Types\EmbedSession;
use Yasminaai\Exceptions\YasminaaiException;
use Yasminaai\Exceptions\YasminaaiApiException;
use Yasminaai\Core\Json\JsonApiRequest;
use Yasminaai\Environments;
use Yasminaai\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Yasminaai\EmbedSessions\Types\GetEmbedSessionsIdResponse;
use Yasminaai\EmbedSessions\Requests\PostEmbedSessionsIdPhotosRequest;
use Yasminaai\EmbedSessions\Types\PostEmbedSessionsIdPhotosResponse;
use Yasminaai\Core\Multipart\MultipartFormData;
use Yasminaai\Core\Multipart\MultipartApiRequest;

class EmbedSessionsClient
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Requests quotes and opens an embeddable session on them in one call, and returns a URL to put in an iframe or a WebView. Takes everything Request Quotes takes, plus where the session will run.
     *
     * The customer compares quotes, chooses add-ons, gives a payout account, uploads vehicle photos and verifies by OTP inside the embed. The issued policy and its payment link are handed back to your page or your app.
     *
     * To show the quotes again after the hour is up, call this again with the same payload. The quote OTP stays valid for hours, so the customer is not asked to verify twice.
     *
     * Register the sites and app links a session may be opened for in API Management first.
     *
     * Example:
     * ```php
     * $client->embedSessions->createEmbedSession(
     *     new PostEmbedSessionsRequest([
     *         'otp' => '1234',
     *         'ownerId' => '7001234567',
     *         'authorizedPersonId' => '1012345678',
     *         'email' => 'fleet@example.com',
     *         'phone' => '0500000000',
     *         'carSequenceNumber' => '123456789',
     *         'isOwnershipTransfer' => false,
     *         'carEstimatedCost' => 45000,
     *         'carModelYear' => 2024,
     *         'drivers' => [
     *             new PostEmbedSessionsRequestDriversItem([
     *                 'ownerId' => '2345678901',
     *                 'birthdate' => new DateTime('1990-03-15'),
     *                 'drivingPercentage' => 100,
     *             ]),
     *         ],
     *         'platform' => PostEmbedSessionsRequestPlatform::Web->value,
     *         'parentOrigin' => 'https://www.example.com',
     *     ]),
     * );
     * ```
     *
     * @param PostEmbedSessionsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EmbedSession
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function createEmbedSession(PostEmbedSessionsRequest $request, ?array $options = null): ?EmbedSession
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "embed-sessions",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return EmbedSession::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new YasminaaiException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new YasminaaiException(message: $e->getMessage(), previous: $e);
        }
        throw new YasminaaiApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Returns a session you created earlier, including its URL and whether it has expired.
     *
     * Example:
     * ```php
     * $client->embedSessions->showEmbedSession(
     *     1,
     * );
     * ```
     *
     * @param int $id The session id returned when it was created.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetEmbedSessionsIdResponse
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function showEmbedSession(int $id, ?array $options = null): ?GetEmbedSessionsIdResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "embed-sessions/{$id}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetEmbedSessionsIdResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new YasminaaiException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new YasminaaiException(message: $e->getMessage(), previous: $e);
        }
        throw new YasminaaiApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * **Embedded flow only.** If your site or app already holds the five vehicle photos comprehensive cover needs, hand them over here after opening the session and before the customer opens the embed. The customer is then not asked to upload photos inside the frame: Yasmina registers this set with the insurance provider itself, against whichever quotation the customer picks.
     *
     * Same files and limits as Upload vehicle photos, without a `quote_price_id`. The photos are checked and stored only; nothing is sent to the provider by this call. All five are required together, and calling it again replaces the stored set.
     *
     * Do not use this from a server-to-server integration: there, upload the photos against the selected quote with Upload vehicle photos.
     *
     * Example:
     * ```php
     * $client->embedSessions->storeVehiclePhotosForAnEmbedSession(
     *     1,
     *     new PostEmbedSessionsIdPhotosRequest([
     *         'front' => File::createFromString("example_front", "example_front"),
     *         'back' => File::createFromString("example_back", "example_back"),
     *         'right' => File::createFromString("example_right", "example_right"),
     *         'left' => File::createFromString("example_left", "example_left"),
     *         'chassis' => File::createFromString("example_chassis", "example_chassis"),
     *     ]),
     * );
     * ```
     *
     * @param int $id The session id returned when it was created.
     * @param PostEmbedSessionsIdPhotosRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     * } $options
     * @return ?PostEmbedSessionsIdPhotosResponse
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function storeVehiclePhotosForAnEmbedSession(int $id, PostEmbedSessionsIdPhotosRequest $request, ?array $options = null): ?PostEmbedSessionsIdPhotosResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $body = new MultipartFormData();
        $body->addPart($request->front->toMultipartFormDataPart('front'));
        $body->addPart($request->back->toMultipartFormDataPart('back'));
        $body->addPart($request->right->toMultipartFormDataPart('right'));
        $body->addPart($request->left->toMultipartFormDataPart('left'));
        $body->addPart($request->chassis->toMultipartFormDataPart('chassis'));
        try {
            $response = $this->client->sendRequest(
                new MultipartApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "embed-sessions/{$id}/photos",
                    method: HttpMethod::POST,
                    body: $body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PostEmbedSessionsIdPhotosResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new YasminaaiException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new YasminaaiException(message: $e->getMessage(), previous: $e);
        }
        throw new YasminaaiApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
