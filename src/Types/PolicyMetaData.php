<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use DateTime;
use Yasminaai\Core\Types\Date;
use Yasminaai\Core\Types\ArrayType;

/**
 * The details the policy was issued on.
 */
class PolicyMetaData extends JsonSerializableType
{
    /**
     * @var ?string $insuranceType Comprehensive or TPL.
     */
    #[JsonProperty('insurance_type')]
    public ?string $insuranceType;

    /**
     * @var ?string $insuranceCompany The insurer behind the policy.
     */
    #[JsonProperty('insurance_company')]
    public ?string $insuranceCompany;

    /**
     * @var ?int $quoteRequestId The quote request this policy came from. Use it to tie the policy back to your own record.
     */
    #[JsonProperty('quote_request_id')]
    public ?int $quoteRequestId;

    /**
     * @var ?string $quoteReferenceId The quote the customer chose.
     */
    #[JsonProperty('quote_reference_id')]
    public ?string $quoteReferenceId;

    /**
     * @var ?string $quotePriceId The priced option the customer chose.
     */
    #[JsonProperty('quote_price_id')]
    public ?string $quotePriceId;

    /**
     * @var ?DateTime $quoteExpiryDate When that price stopped being valid.
     */
    #[JsonProperty('quote_expiry_date'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $quoteExpiryDate;

    /**
     * @var ?DateTime $policyStartDate First day of cover, as sent when the policy was issued.
     */
    #[JsonProperty('policy_start_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $policyStartDate;

    /**
     * @var ?string $newOwnerId National or Iqama id of the person insured.
     */
    #[JsonProperty('new_owner_id')]
    public ?string $newOwnerId;

    /**
     * @var ?string $previousOwnerId Set when the vehicle is being transferred.
     */
    #[JsonProperty('previous_owner_id')]
    public ?string $previousOwnerId;

    /**
     * @var ?int $carSequenceNumber The vehicle, when identified by sequence number.
     */
    #[JsonProperty('car_sequence_number')]
    public ?int $carSequenceNumber;

    /**
     * @var ?string $customNumber The vehicle, when identified by customs card number.
     */
    #[JsonProperty('custom_number')]
    public ?string $customNumber;

    /**
     * @var ?string $iban The customer's payout account. Refunds are transferred to it; it is never charged.
     */
    #[JsonProperty('iban')]
    public ?string $iban;

    /**
     * @var ?array<string> $benefits The optional add-ons the customer chose.
     */
    #[JsonProperty('benefits'), ArrayType(['string'])]
    public ?array $benefits;

    /**
     * @param array{
     *   insuranceType?: ?string,
     *   insuranceCompany?: ?string,
     *   quoteRequestId?: ?int,
     *   quoteReferenceId?: ?string,
     *   quotePriceId?: ?string,
     *   quoteExpiryDate?: ?DateTime,
     *   policyStartDate?: ?DateTime,
     *   newOwnerId?: ?string,
     *   previousOwnerId?: ?string,
     *   carSequenceNumber?: ?int,
     *   customNumber?: ?string,
     *   iban?: ?string,
     *   benefits?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->insuranceType = $values['insuranceType'] ?? null;
        $this->insuranceCompany = $values['insuranceCompany'] ?? null;
        $this->quoteRequestId = $values['quoteRequestId'] ?? null;
        $this->quoteReferenceId = $values['quoteReferenceId'] ?? null;
        $this->quotePriceId = $values['quotePriceId'] ?? null;
        $this->quoteExpiryDate = $values['quoteExpiryDate'] ?? null;
        $this->policyStartDate = $values['policyStartDate'] ?? null;
        $this->newOwnerId = $values['newOwnerId'] ?? null;
        $this->previousOwnerId = $values['previousOwnerId'] ?? null;
        $this->carSequenceNumber = $values['carSequenceNumber'] ?? null;
        $this->customNumber = $values['customNumber'] ?? null;
        $this->iban = $values['iban'] ?? null;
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
