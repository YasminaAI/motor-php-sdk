<?php

namespace Yasminaai\VehicleLookups;

use Psr\Http\Client\ClientInterface;
use Yasminaai\Core\Client\RawClient;
use Yasminaai\VehicleLookups\Requests\GetVehicleMakersRequest;
use Yasminaai\Types\VehicleLookupItem;
use Yasminaai\Exceptions\YasminaaiException;
use Yasminaai\Exceptions\YasminaaiApiException;
use Yasminaai\Core\Json\JsonApiRequest;
use Yasminaai\Environments;
use Yasminaai\Core\Client\HttpMethod;
use Yasminaai\Core\Json\JsonDecoder;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Yasminaai\VehicleLookups\Requests\GetVehicleModelsRequest;
use Yasminaai\VehicleLookups\Requests\GetVehicleBodyTypesRequest;

class VehicleLookupsClient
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
     * Returns vehicle makers that have at least one model. Use the returned code when requesting a quote with a customs number.
     *
     * Example:
     * ```php
     * $client->vehicleLookups->listVehicleMakers(
     *     new GetVehicleMakersRequest([
     *         'q' => 'Toyota',
     *     ]),
     * );
     * ```
     *
     * @param GetVehicleMakersRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?array<VehicleLookupItem>
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function listVehicleMakers(GetVehicleMakersRequest $request = new GetVehicleMakersRequest(), ?array $options = null): ?array
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->q != null) {
            $query['q'] = $request->q;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "vehicle-makers",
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
                return JsonDecoder::decodeArray($json, [VehicleLookupItem::class]); // @phpstan-ignore-line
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
     * Returns models belonging to the selected maker. The model code submitted in a customs-number quote must belong to its maker code.
     *
     * Example:
     * ```php
     * $client->vehicleLookups->listVehicleModels(
     *     new GetVehicleModelsRequest([
     *         'makerCode' => 101,
     *         'q' => 'Toyota',
     *     ]),
     * );
     * ```
     *
     * @param GetVehicleModelsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?array<VehicleLookupItem>
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function listVehicleModels(GetVehicleModelsRequest $request, ?array $options = null): ?array
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        $query['maker_code'] = $request->makerCode;
        if ($request->q != null) {
            $query['q'] = $request->q;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "vehicle-models",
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
                return JsonDecoder::decodeArray($json, [VehicleLookupItem::class]); // @phpstan-ignore-line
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
     * Returns body types accepted when requesting a quote with a customs number.
     *
     * Example:
     * ```php
     * $client->vehicleLookups->listVehicleBodyTypes(
     *     new GetVehicleBodyTypesRequest([
     *         'q' => 'Toyota',
     *     ]),
     * );
     * ```
     *
     * @param GetVehicleBodyTypesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?array<VehicleLookupItem>
     * @throws YasminaaiException
     * @throws YasminaaiApiException
     */
    public function listVehicleBodyTypes(GetVehicleBodyTypesRequest $request = new GetVehicleBodyTypesRequest(), ?array $options = null): ?array
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->q != null) {
            $query['q'] = $request->q;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Sandbox->value,
                    path: "vehicle-body-types",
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
                return JsonDecoder::decodeArray($json, [VehicleLookupItem::class]); // @phpstan-ignore-line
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
