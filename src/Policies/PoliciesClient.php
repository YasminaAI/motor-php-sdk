<?php

namespace Yasminaai\Policies;

use Psr\Http\Client\ClientInterface;
use Yasminaai\Core\Client\RawClient;
use Yasminaai\Types\Policy;
use Yasminaai\Exceptions\YasminaaiException;
use Yasminaai\Exceptions\YasminaaiApiException;
use Yasminaai\Core\Json\JsonApiRequest;
use Yasminaai\Environments;
use Yasminaai\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Yasminaai\Policies\Requests\GetPoliciesRequest;
use Yasminaai\Types\PaginatedPolicyResponse;
use Yasminaai\Core\Json\JsonSerializer;
use Yasminaai\Policies\Requests\PostPoliciesRequest;

class PoliciesClient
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
     * Show a specific policy
     *
     * Example:
     * ```php
     * $client->policies->showPolicy(
     *     1,
     * );
     * ```
     *
     * @param int $carPolicy
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Policy
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function showPolicy(int $carPolicy, ?array $options = null): ?Policy
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "policies/{$carPolicy}",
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
                return Policy::fromJson($json);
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
     * Listing requested policies
     *
     * Example:
     * ```php
     * $client->policies->listPolicies(
     *     new GetPoliciesRequest([
     *         'dateFrom' => new DateTime('2026-06-01'),
     *         'dateTo' => new DateTime('2026-06-30'),
     *         'includeAggregates' => true,
     *     ]),
     * );
     * ```
     *
     * @param GetPoliciesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PaginatedPolicyResponse
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function listPolicies(GetPoliciesRequest $request = new GetPoliciesRequest(), ?array $options = null): ?PaginatedPolicyResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->quoteRequestId != null) {
            $query['quote_request_id'] = $request->quoteRequestId;
        }
        if ($request->quotePriceId != null) {
            $query['quote_price_id'] = $request->quotePriceId;
        }
        if ($request->providerPolicyId != null) {
            $query['provider_policy_id'] = $request->providerPolicyId;
        }
        if ($request->carSequenceNumber != null) {
            $query['car_sequence_number'] = $request->carSequenceNumber;
        }
        if ($request->newOwnerId != null) {
            $query['new_owner_id'] = $request->newOwnerId;
        }
        if ($request->previousOwnerId != null) {
            $query['previous_owner_id'] = $request->previousOwnerId;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        if ($request->minPrice != null) {
            $query['min_price'] = $request->minPrice;
        }
        if ($request->maxPrice != null) {
            $query['max_price'] = $request->maxPrice;
        }
        if ($request->perPage != null) {
            $query['per_page'] = $request->perPage;
        }
        if ($request->dateFrom != null) {
            $query['date_from'] = JsonSerializer::serializeDate($request->dateFrom);
        }
        if ($request->dateTo != null) {
            $query['date_to'] = JsonSerializer::serializeDate($request->dateTo);
        }
        if ($request->includeAggregates != null) {
            $query['include_aggregates'] = $request->includeAggregates;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "policies",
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
                return PaginatedPolicyResponse::fromJson($json);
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
     * For issuing a new policy
     *
     * Example:
     * ```php
     * $client->policies->issuePolicy(
     *     new PostPoliciesRequest([
     *         'otp' => '1234',
     *         'quoteRequestId' => 123,
     *         'quoteReferenceId' => '550e8400-e29b-41d4-a716-446655440000',
     *         'quotePriceId' => '550e8400-e29b-41d4-a716-446655440001',
     *     ]),
     * );
     * ```
     *
     * @param PostPoliciesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?Policy
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function issuePolicy(PostPoliciesRequest $request, ?array $options = null): ?Policy
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "policies",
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
                return Policy::fromJson($json);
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
