<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use Yasminaai\Core\Types\ArrayType;
use DateTime;
use Yasminaai\Core\Types\Date;

/**
 * The quote request as stored by Yasmina. It echoes the values you sent — so a stored response is enough to re-render the customer's page later — and adds the top-level `id` and the `quotes` array of provider offers. Policy issuance points back at one exact selection inside this response: the top-level `id`, one `quotes[].quote_reference_id`, one `quotes[].prices[].quote_price_id` from that same quote, and the `quote_benefit_id` of each paid benefit the customer chose.
 */
class QuoteResponse extends JsonSerializableType
{
    /**
     * @var ?int $id Yasmina's identifier for this quote request. Send it as `quote_request_id` when issuing a policy, and use it with the Show Quote and Delete Quote APIs.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?array<CompanyQuote> $quotes One entry per offer returned by the insurance providers. Empty when no provider priced this vehicle and driver combination.
     */
    #[JsonProperty('quotes'), ArrayType([CompanyQuote::class])]
    public ?array $quotes;

    /**
     * @var ?string $clientId Your client identifier. The same value on every quote request you create.
     */
    #[JsonProperty('client_id')]
    public ?string $clientId;

    /**
     * @var ?QuoteResponseAttachments $attachments The five vehicle photos once uploaded, keyed by position. `null` until the Upload Vehicle Photos API is called.
     */
    #[JsonProperty('attachments')]
    public ?QuoteResponseAttachments $attachments;

    /**
     * @var ?DateTime $createdAt When the quote request was made. Read it together with `quotes[].quote_expiry_date` when deciding whether to re-quote.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?DateTime $updatedAt When the record last changed, for example after vehicle photos were uploaded.
     */
    #[JsonProperty('updated_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @var ?string $ownerId The owner's national ID (starts with 1) or Iqama ID (starts with 2), echoed from the request.
     */
    #[JsonProperty('owner_id')]
    public ?string $ownerId;

    /**
     * @var ?string $phone The owner's phone number
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?DateTime $birthdate The owner's birthdate. Hijri for Saudi nationals, Gregorian for others. Null for a company buyer, whose drivers carry their own
     */
    #[JsonProperty('birthdate'), Date(Date::TYPE_DATE)]
    public ?DateTime $birthdate;

    /**
     * @var ?int $carSequenceNumber The car sequence number, 5 to 10 digits
     */
    #[JsonProperty('car_sequence_number')]
    public ?int $carSequenceNumber;

    /**
     * @var ?string $customNumber Customs card number for an imported vehicle. Present when custom_number was used in the request.
     */
    #[JsonProperty('custom_number')]
    public ?string $customNumber;

    /**
     * @var ?int $makerCode Vehicle maker code used to register a customs-card vehicle.
     */
    #[JsonProperty('maker_code')]
    public ?int $makerCode;

    /**
     * @var ?int $modelCode Vehicle model code used to register a customs-card vehicle.
     */
    #[JsonProperty('model_code')]
    public ?int $modelCode;

    /**
     * @var ?int $bodyTypeCode Vehicle body-type code used to register a customs-card vehicle.
     */
    #[JsonProperty('body_type_code')]
    public ?int $bodyTypeCode;

    /**
     * @var ?bool $isOwnershipTransfer Whether it was a car transfer or not
     */
    #[JsonProperty('is_ownership_transfer')]
    public ?bool $isOwnershipTransfer;

    /**
     * @var ?float $carEstimatedCost The estimated cost of the car
     */
    #[JsonProperty('car_estimated_cost')]
    public ?float $carEstimatedCost;

    /**
     * @var ?int $carModelYear The car model year
     */
    #[JsonProperty('car_model_year')]
    public ?int $carModelYear;

    /**
     * @var ?DateTime $startDate Requested policy start date in YYYY-MM-DD. Returned if provided in the quote request.
     */
    #[JsonProperty('start_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $startDate;

    /**
     * @var ?array<QuoteResponseDriversItem> $drivers List of drivers associated with this quote request. Returned if drivers were provided in the request.
     */
    #[JsonProperty('drivers'), ArrayType([QuoteResponseDriversItem::class])]
    public ?array $drivers;

    /**
     * @var ?string $email The owner's email, echoed from the request.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $currentCarOwnerId The current owner's ID on an ownership transfer. Filled with `owner_id` when `is_ownership_transfer` is false.
     */
    #[JsonProperty('current_car_owner_id')]
    public ?string $currentCarOwnerId;

    /**
     * @param array{
     *   id?: ?int,
     *   quotes?: ?array<CompanyQuote>,
     *   clientId?: ?string,
     *   attachments?: ?QuoteResponseAttachments,
     *   createdAt?: ?DateTime,
     *   updatedAt?: ?DateTime,
     *   ownerId?: ?string,
     *   phone?: ?string,
     *   birthdate?: ?DateTime,
     *   carSequenceNumber?: ?int,
     *   customNumber?: ?string,
     *   makerCode?: ?int,
     *   modelCode?: ?int,
     *   bodyTypeCode?: ?int,
     *   isOwnershipTransfer?: ?bool,
     *   carEstimatedCost?: ?float,
     *   carModelYear?: ?int,
     *   startDate?: ?DateTime,
     *   drivers?: ?array<QuoteResponseDriversItem>,
     *   email?: ?string,
     *   currentCarOwnerId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->quotes = $values['quotes'] ?? null;
        $this->clientId = $values['clientId'] ?? null;
        $this->attachments = $values['attachments'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
        $this->ownerId = $values['ownerId'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->birthdate = $values['birthdate'] ?? null;
        $this->carSequenceNumber = $values['carSequenceNumber'] ?? null;
        $this->customNumber = $values['customNumber'] ?? null;
        $this->makerCode = $values['makerCode'] ?? null;
        $this->modelCode = $values['modelCode'] ?? null;
        $this->bodyTypeCode = $values['bodyTypeCode'] ?? null;
        $this->isOwnershipTransfer = $values['isOwnershipTransfer'] ?? null;
        $this->carEstimatedCost = $values['carEstimatedCost'] ?? null;
        $this->carModelYear = $values['carModelYear'] ?? null;
        $this->startDate = $values['startDate'] ?? null;
        $this->drivers = $values['drivers'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->currentCarOwnerId = $values['currentCarOwnerId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
