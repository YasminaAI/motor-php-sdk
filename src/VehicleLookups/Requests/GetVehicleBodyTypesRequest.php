<?php

namespace Yasminaai\VehicleLookups\Requests;

use Yasminaai\Core\Json\JsonSerializableType;

class GetVehicleBodyTypesRequest extends JsonSerializableType
{
    /**
     * @var ?string $q Case-insensitive English or Arabic name search. An exact numeric code is also accepted.
     */
    public ?string $q;

    /**
     * @param array{
     *   q?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->q = $values['q'] ?? null;
    }
}
