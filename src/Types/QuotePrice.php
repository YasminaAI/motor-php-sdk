<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;

/**
 * One price option inside a provider quote. A quote carries several of these — the same cover at different deductibles — so a higher deductible buys a lower premium. Comprehensive quotes commonly return ten or more options; TPL quotes usually return one.
 */
class QuotePrice extends JsonSerializableType
{
    /**
     * @var ?string $quotePriceId Identifies the price the customer selected. Send it as `quote_price_id` to the Issue Policy OTP API, the Issue Policy API and the Upload Vehicle Photos API. It belongs to one quote only — it must be sent with the `quote_reference_id` of the quote it came from.
     */
    #[JsonProperty('quote_price_id')]
    public ?string $quotePriceId;

    /**
     * @var ?float $deductible The excess in SAR that the customer pays out of pocket on each claim. `null` on TPL quotes, which have no deductible.
     */
    #[JsonProperty('deductible')]
    public ?float $deductible;

    /**
     * @var ?float $subtotal Premium for this option in SAR, before VAT.
     */
    #[JsonProperty('subtotal')]
    public ?float $subtotal;

    /**
     * @var ?float $vatPercentage VAT rate applied to the premium, as a percentage.
     */
    #[JsonProperty('vat_percentage')]
    public ?float $vatPercentage;

    /**
     * @var ?float $vat VAT amount in SAR for this option.
     */
    #[JsonProperty('vat')]
    public ?float $vat;

    /**
     * @var ?float $total `subtotal` + `vat`: what the customer pays for the cover itself. It does not include optional benefits — each paid benefit adds its own `amount` and `vat` on top.
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @param array{
     *   quotePriceId?: ?string,
     *   deductible?: ?float,
     *   subtotal?: ?float,
     *   vatPercentage?: ?float,
     *   vat?: ?float,
     *   total?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->quotePriceId = $values['quotePriceId'] ?? null;
        $this->deductible = $values['deductible'] ?? null;
        $this->subtotal = $values['subtotal'] ?? null;
        $this->vatPercentage = $values['vatPercentage'] ?? null;
        $this->vat = $values['vat'] ?? null;
        $this->total = $values['total'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
