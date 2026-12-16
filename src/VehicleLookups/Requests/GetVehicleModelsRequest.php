<?php

namespace Yasminaai\VehicleLookups\Requests;

use Yasminaai\Core\Json\JsonSerializableType;

class GetVehicleModelsRequest extends JsonSerializableType
{
    /**
     * @var int $makerCode Maker code returned by GET /vehicle-makers.
     */
    public int $makerCode;

    /**
     * @var ?string $q Case-insensitive English or Arabic name search. An exact numeric code is also accepted.
     */
    public ?string $q;

    /**
     * @param array{
     *   makerCode: int,
     *   q?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->makerCode = $values['makerCode'];
        $this->q = $values['q'] ?? null;
    }
}
