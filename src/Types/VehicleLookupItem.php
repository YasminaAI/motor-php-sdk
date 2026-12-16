<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;

class VehicleLookupItem extends JsonSerializableType
{
    /**
     * @var int $code Provider-compatible vehicle lookup code.
     */
    #[JsonProperty('code')]
    public int $code;

    /**
     * @var ?string $nameEn English display name.
     */
    #[JsonProperty('name_en')]
    public ?string $nameEn;

    /**
     * @var ?string $nameAr Arabic display name.
     */
    #[JsonProperty('name_ar')]
    public ?string $nameAr;

    /**
     * @param array{
     *   code: int,
     *   nameEn?: ?string,
     *   nameAr?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->code = $values['code'];
        $this->nameEn = $values['nameEn'] ?? null;
        $this->nameAr = $values['nameAr'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
