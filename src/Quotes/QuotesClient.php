<?php

namespace Yasminaai\Quotes;

use Psr\Http\Client\ClientInterface;
use Yasminaai\Core\Client\RawClient;
use Yasminaai\Types\QuoteResponse;
use Yasminaai\Exceptions\YasminaaiException;
use Yasminaai\Exceptions\YasminaaiApiException;
use Yasminaai\Core\Json\JsonApiRequest;
use Yasminaai\Environments;
use Yasminaai\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Yasminaai\Quotes\Types\DeleteQuoteRequestsIdResponse;
use Yasminaai\Quotes\Requests\GetQuoteRequestsRequest;
use Yasminaai\Types\PaginatedQuoteResponse;
use Yasminaai\Core\Json\JsonSerializer;
use Yasminaai\Quotes\Requests\PostQuoteRequestsRequest;
use Yasminaai\Quotes\Requests\PostQuoteRequestsIdAttachmentsRequest;
use Yasminaai\Quotes\Types\PostQuoteRequestsIdAttachmentsResponse;
use Yasminaai\Core\Multipart\MultipartFormData;
use Yasminaai\Core\Multipart\MultipartApiRequest;

class QuotesClient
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
     * Example:
     * ```php
     * $client->quotes->showQuote(
     *     1,
     * );
     * ```
     *
     * @param int $id
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?QuoteResponse
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function showQuote(int $id, ?array $options = null): ?QuoteResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "quote-requests/{$id}",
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
                return QuoteResponse::fromJson($json);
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
     * Example:
     * ```php
     * $client->quotes->deleteQuote(
     *     1,
     * );
     * ```
     *
     * @param int $id
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteQuoteRequestsIdResponse
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function deleteQuote(int $id, ?array $options = null): ?DeleteQuoteRequestsIdResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "quote-requests/{$id}",
                    method: HttpMethod::DELETE,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return DeleteQuoteRequestsIdResponse::fromJson($json);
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
     * Example:
     * ```php
     * $client->quotes->listQuotes(
     *     new GetQuoteRequestsRequest([
     *         'ownerId' => '1234567890',
     *         'dateFrom' => new DateTime('2026-06-01'),
     *         'dateTo' => new DateTime('2026-06-30'),
     *         'perPage' => 10,
     *         'includeAggregates' => true,
     *     ]),
     * );
     * ```
     *
     * @param GetQuoteRequestsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PaginatedQuoteResponse
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function listQuotes(GetQuoteRequestsRequest $request = new GetQuoteRequestsRequest(), ?array $options = null): ?PaginatedQuoteResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->ownerId != null) {
            $query['owner_id'] = $request->ownerId;
        }
        if ($request->dateFrom != null) {
            $query['date_from'] = JsonSerializer::serializeDate($request->dateFrom);
        }
        if ($request->dateTo != null) {
            $query['date_to'] = JsonSerializer::serializeDate($request->dateTo);
        }
        if ($request->perPage != null) {
            $query['per_page'] = $request->perPage;
        }
        if ($request->includeAggregates != null) {
            $query['include_aggregates'] = $request->includeAggregates;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "quote-requests",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return PaginatedQuoteResponse::fromJson($json);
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
     * For getting prices with benefits.
     * The Quote IDs can be used later to issue a policy
     *
     * Example:
     * ```php
     * $client->quotes->requestQuotes(
     *     new PostQuoteRequestsRequest([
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
     *             new PostQuoteRequestsRequestDriversItem([
     *                 'ownerId' => '2345678901',
     *                 'birthdate' => new DateTime('1990-03-15'),
     *                 'drivingPercentage' => 100,
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param PostQuoteRequestsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?QuoteResponse
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function requestQuotes(PostQuoteRequestsRequest $request, ?array $options = null): ?QuoteResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $headers = [];
        if ($request->acceptLanguage != null) {
            $headers['Accept-Language'] = $request->acceptLanguage;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "quote-requests",
                    method: HttpMethod::POST,
                    headers: $headers,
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
                return QuoteResponse::fromJson($json);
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
     * Uploads the five vehicle photos required for comprehensive cover and registers them with the insurance provider against the selected quote. Call it before requesting the payment OTP: the provider downloads and checks every image during this call, so a photo it cannot read is rejected while the customer can still retake it, rather than after they have paid. All five are required together — a partial set is rejected. The provider keeps the first set of photos it accepts for a vehicle, so a later upload for the same vehicle still returns 200 with `already_registered: true` and leaves the registered photos as they are. The quote_price_id must belong to a comprehensive quote. In the embedded flow, photos stored with Store vehicle photos for an embed session are registered by the embed itself; you do not call this endpoint.
     *
     * Example:
     * ```php
     * $client->quotes->uploadVehiclePhotos(
     *     11,
     *     new PostQuoteRequestsIdAttachmentsRequest([
     *         'front' => File::createFromString("example_front", "example_front"),
     *         'back' => File::createFromString("example_back", "example_back"),
     *         'right' => File::createFromString("example_right", "example_right"),
     *         'left' => File::createFromString("example_left", "example_left"),
     *         'chassis' => File::createFromString("example_chassis", "example_chassis"),
     *         'quotePriceId' => 'quote_price_id',
     *     ]),
     * );
     * ```
     *
     * @param int $id ID of the quote request the photos belong to
     * @param PostQuoteRequestsIdAttachmentsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     * } $options
     * @return ?PostQuoteRequestsIdAttachmentsResponse
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function uploadVehiclePhotos(int $id, PostQuoteRequestsIdAttachmentsRequest $request, ?array $options = null): ?PostQuoteRequestsIdAttachmentsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $body = new MultipartFormData();
        $body->add(name: 'quote_price_id', value: $request->quotePriceId);
        $body->addPart($request->front->toMultipartFormDataPart('front'));
        $body->addPart($request->back->toMultipartFormDataPart('back'));
        $body->addPart($request->right->toMultipartFormDataPart('right'));
        $body->addPart($request->left->toMultipartFormDataPart('left'));
        $body->addPart($request->chassis->toMultipartFormDataPart('chassis'));
        try {
            $response = $this->client->sendRequest(
                new MultipartApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "quote-requests/{$id}/attachments",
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
                return PostQuoteRequestsIdAttachmentsResponse::fromJson($json);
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
