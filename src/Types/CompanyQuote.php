<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use DateTime;
use Yasminaai\Core\Types\Date;
use Yasminaai\Core\Types\ArrayType;

/**
 * One offer from one insurance provider. The same company can appear several times in `quotes`: each entry is a distinct combination of cover type (`type`) and repair type (`fix_type`), with its own reference, prices and benefits. Group by `company_name` if you want one card per company.
 */
class CompanyQuote extends JsonSerializableType
{
    /**
     * @var ?string $quoteReferenceId The provider's identifier for this offer. Send it as `quote_reference_id` to the Issue Policy OTP API and the Issue Policy API. It is unique per offer, not per company.
     */
    #[JsonProperty('quote_reference_id')]
    public ?string $quoteReferenceId;

    /**
     * @var ?string $companyName English name of the insurance company.
     */
    #[JsonProperty('company_name')]
    public ?string $companyName;

    /**
     * @var ?string $companyNameAr Arabic name of the insurance company. Use this field instead of `company_name` when rendering Arabic UIs. Falls back to the English name for companies that are not yet mapped.
     */
    #[JsonProperty('company_name_ar')]
    public ?string $companyNameAr;

    /**
     * @var ?string $companyLogoUrl Absolute CDN URL of the company's wide logo, for quote cards. Empty string when no logo is on file. The CDN host differs between sandbox and production — render the URL as returned rather than rebuilding it.
     */
    #[JsonProperty('company_logo_url')]
    public ?string $companyLogoUrl;

    /**
     * @var ?string $squareCompanyLogoUrl Absolute CDN URL of the company's square logo, for avatars and list rows. Empty string when none is on file.
     */
    #[JsonProperty('square_company_logo_url')]
    public ?string $squareCompanyLogoUrl;

    /**
     * @var ?string $companyLogo Deprecated. A path relative to Yasmina's own web app rather than a usable URL. Kept for backward compatibility — use `company_logo_url`.
     */
    #[JsonProperty('company_logo')]
    public ?string $companyLogo;

    /**
     * @var ?value-of<CompanyQuoteType> $type Normalised cover category, and the field to filter and group on. `Comprehensive` covers the customer's own vehicle as well as third parties, `TPL` is third-party liability only, and `TPL +` covers every enhanced third-party product regardless of what the provider calls it.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $insuranceTypeDisplay The provider's own wording for the product, unnormalised (e.g. "TPL Plus", "TPL + OD", "Wafi Smart"). Show this to the customer; filter on `type`.
     */
    #[JsonProperty('insurance_type_display')]
    public ?string $insuranceTypeDisplay;

    /**
     * @var ?string $insuranceTypeDisplayAr Arabic translation of `insurance_type_display`. Use this field for Arabic UIs. Falls back to the English value for provider-specific products that do not have a translation.
     */
    #[JsonProperty('insurance_type_display_ar')]
    public ?string $insuranceTypeDisplayAr;

    /**
     * @var ?string $fixType Where a claim is repaired: `Agency` (the manufacturer's authorised dealer, more expensive) or `workshop` (an approved independent garage). Empty on TPL quotes, which carry no own-damage repair. This is the usual reason two quotes from the same company differ in price.
     */
    #[JsonProperty('fix_type')]
    public ?string $fixType;

    /**
     * @var ?float $vehicleEstimatedValue The vehicle value this quote was priced against, in SAR — the provider's own valuation, falling back to the `car_estimated_cost` you sent when the provider does not return one. On Comprehensive quotes it is the ceiling of an own-damage payout.
     */
    #[JsonProperty('vehicle_estimated_value')]
    public ?float $vehicleEstimatedValue;

    /**
     * @var ?DateTime $quoteExpiryDate When the provider's offer lapses. Validity varies by provider and product, from days to months. After this moment the offer can no longer be issued — request fresh quotes instead of replaying a stored response.
     */
    #[JsonProperty('quote_expiry_date'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $quoteExpiryDate;

    /**
     * @var ?array<QuotePrice> $prices The price options for this quote, one per deductible.
     */
    #[JsonProperty('prices'), ArrayType([QuotePrice::class])]
    public ?array $prices;

    /**
     * @var ?array<Benefit> $benefits The benefits attached to this quote, both the ones included in the cover (`amount` = 0) and the optional paid extras (`amount` > 0).
     */
    #[JsonProperty('benefits'), ArrayType([Benefit::class])]
    public ?array $benefits;

    /**
     * @param array{
     *   quoteReferenceId?: ?string,
     *   companyName?: ?string,
     *   companyNameAr?: ?string,
     *   companyLogoUrl?: ?string,
     *   squareCompanyLogoUrl?: ?string,
     *   companyLogo?: ?string,
     *   type?: ?value-of<CompanyQuoteType>,
     *   insuranceTypeDisplay?: ?string,
     *   insuranceTypeDisplayAr?: ?string,
     *   fixType?: ?string,
     *   vehicleEstimatedValue?: ?float,
     *   quoteExpiryDate?: ?DateTime,
     *   prices?: ?array<QuotePrice>,
     *   benefits?: ?array<Benefit>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->quoteReferenceId = $values['quoteReferenceId'] ?? null;
        $this->companyName = $values['companyName'] ?? null;
        $this->companyNameAr = $values['companyNameAr'] ?? null;
        $this->companyLogoUrl = $values['companyLogoUrl'] ?? null;
        $this->squareCompanyLogoUrl = $values['squareCompanyLogoUrl'] ?? null;
        $this->companyLogo = $values['companyLogo'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->insuranceTypeDisplay = $values['insuranceTypeDisplay'] ?? null;
        $this->insuranceTypeDisplayAr = $values['insuranceTypeDisplayAr'] ?? null;
        $this->fixType = $values['fixType'] ?? null;
        $this->vehicleEstimatedValue = $values['vehicleEstimatedValue'] ?? null;
        $this->quoteExpiryDate = $values['quoteExpiryDate'] ?? null;
        $this->prices = $values['prices'] ?? null;
        $this->benefits = $values['benefits'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
