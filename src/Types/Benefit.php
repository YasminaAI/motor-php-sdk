<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;

/**
 * An add-on attached to a provider quote. `amount` tells the two kinds apart: `0` means the benefit is already included in the cover at no extra cost and must not be sent when issuing; a value greater than `0` means it is optional and is only added if you send its `quote_benefit_id` in the `benefits` array of the Issue Policy API.
 */
class Benefit extends JsonSerializableType
{
    /**
     * @var ?string $quoteBenefitId Identifies this benefit on this quote. Send the IDs of the paid benefits the customer selected as the `benefits` array when issuing. The same benefit on another provider's quote has a different ID.
     */
    #[JsonProperty('quote_benefit_id')]
    public ?string $quoteBenefitId;

    /**
     * @var ?string $id The provider's benefit code. Stable across quote requests, so it is the right key for mapping benefits to your own copy and icons, or for remembering a customer's preferences.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name English name of the benefit.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $nameAr Arabic name of the benefit. Use this field instead of `name` when rendering Arabic UIs.
     */
    #[JsonProperty('name_ar')]
    public ?string $nameAr;

    /**
     * @var ?float $amount Price of the benefit in SAR, excluding VAT. `0` means the benefit is included with the cover at no extra cost.
     */
    #[JsonProperty('amount')]
    public ?float $amount;

    /**
     * @var ?float $vat VAT on `amount`, in SAR. `0` for included benefits.
     */
    #[JsonProperty('vat')]
    public ?float $vat;

    /**
     * @var ?string $url Provider link to the benefit's terms, when one is supplied. Usually `null`.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @param array{
     *   quoteBenefitId?: ?string,
     *   id?: ?string,
     *   name?: ?string,
     *   nameAr?: ?string,
     *   amount?: ?float,
     *   vat?: ?float,
     *   url?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->quoteBenefitId = $values['quoteBenefitId'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->nameAr = $values['nameAr'] ?? null;
        $this->amount = $values['amount'] ?? null;
        $this->vat = $values['vat'] ?? null;
        $this->url = $values['url'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
