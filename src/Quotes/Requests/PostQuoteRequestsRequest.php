<?php

namespace Yasminaai\Quotes\Requests;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Quotes\Types\PostQuoteRequestsRequestAcceptLanguage;
use Yasminaai\Core\Json\JsonProperty;
use DateTime;
use Yasminaai\Core\Types\Date;
use Yasminaai\Quotes\Types\PostQuoteRequestsRequestDriversItem;
use Yasminaai\Core\Types\ArrayType;

class PostQuoteRequestsRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<PostQuoteRequestsRequestAcceptLanguage> $acceptLanguage Set to ar to receive Arabic-localized quote content.
     */
    public ?string $acceptLanguage;

    /**
     * @var string $otp The OTP received by the customer from the Request OTP API
     */
    #[JsonProperty('otp')]
    public string $otp;

    /**
     * @var string $ownerId The buyer's ID, 10 digits. For a person: a national ID (starts with 1 for Saudi nationals) or an Iqama ID (starts with 2 for residents). For a company (SME Motor): its Commercial Registration number (starts with 7), together with authorized_person_id and drivers.
     */
    #[JsonProperty('owner_id')]
    public string $ownerId;

    /**
     * @var ?string $authorizedPersonId Company buyer only (owner_id starts with 7), and required then: the national ID or Iqama ID of the person authorized to act for the company, who verifies by OTP and signs. Not accepted for an individual buyer.
     */
    #[JsonProperty('authorized_person_id')]
    public ?string $authorizedPersonId;

    /**
     * @var string $email Email address must be valid and belongs to the customer
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var string $phone Phone number must start with 05 and be 10 digits
     */
    #[JsonProperty('phone')]
    public string $phone;

    /**
     * @var ?DateTime $birthdate Individual buyer only, and required then: the owner's birthdate in YYYY-MM-DD format. For a Saudi national ID (starts with 1) give the Hijri (Umm al-Qura) date printed on the ID, for example 1409-09-14; for an Iqama ID (starts with 2) give a Gregorian date. The owner must be between 18 and 110 years old. A company buyer (owner_id starts with 7) has no birthdate: each of its drivers carries their own, and one sent for a company is ignored.
     */
    #[JsonProperty('birthdate'), Date(Date::TYPE_DATE)]
    public ?DateTime $birthdate;

    /**
     * @var ?string $carSequenceNumber Car sequence number must be 5 to 10 digits
     */
    #[JsonProperty('car_sequence_number')]
    public ?string $carSequenceNumber;

    /**
     * @var ?string $customNumber Customs card number between 100000 and 9999999999 for an imported vehicle. When provided, maker_code, model_code, and body_type_code are required, and car_sequence_number must be omitted.
     */
    #[JsonProperty('custom_number')]
    public ?string $customNumber;

    /**
     * @var ?int $makerCode Required with custom_number. Use a code returned by GET /vehicle-makers.
     */
    #[JsonProperty('maker_code')]
    public ?int $makerCode;

    /**
     * @var ?int $modelCode Required with custom_number. Use a code returned by GET /vehicle-models for the selected maker_code.
     */
    #[JsonProperty('model_code')]
    public ?int $modelCode;

    /**
     * @var ?int $bodyTypeCode Required with custom_number. Use a code returned by GET /vehicle-body-types.
     */
    #[JsonProperty('body_type_code')]
    public ?int $bodyTypeCode;

    /**
     * @var ?bool $isOwnershipTransfer Indicates if the ownership is being transferred
     */
    #[JsonProperty('is_ownership_transfer')]
    public ?bool $isOwnershipTransfer;

    /**
     * @var ?string $currentCarOwnerId Required if is_ownership_transfer is true; the current owner's national ID (starts with 1) or Iqama ID (starts with 2). Must be exactly 10 digits.
     */
    #[JsonProperty('current_car_owner_id')]
    public ?string $currentCarOwnerId;

    /**
     * @var float $carEstimatedCost Estimated cost of the car
     */
    #[JsonProperty('car_estimated_cost')]
    public float $carEstimatedCost;

    /**
     * @var ?int $carModelYear Car model year between 1950 and next year
     */
    #[JsonProperty('car_model_year')]
    public ?int $carModelYear;

    /**
     * @var ?DateTime $startDate Desired policy start date in YYYY-MM-DD. Must be between tomorrow and 28 days from today (inclusive). The platform validates this range server-side.
     */
    #[JsonProperty('start_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $startDate;

    /**
     * @var ?array<PostQuoteRequestsRequestDriversItem> $drivers List of drivers for the vehicle, up to four. Optional for an individual buyer: when provided, the owner must be among the drivers with at least 25%; when omitted, the owner is the sole driver at 100%. Required for a company buyer (owner_id starts with 7), with at least one driver: a company cannot drive, and its authorized person is not assumed to drive, so list exactly who does. In both cases the driving_percentage values must add up to 100.
     */
    #[JsonProperty('drivers'), ArrayType([PostQuoteRequestsRequestDriversItem::class])]
    public ?array $drivers;

    /**
     * @param array{
     *   otp: string,
     *   ownerId: string,
     *   email: string,
     *   phone: string,
     *   carEstimatedCost: float,
     *   acceptLanguage?: ?value-of<PostQuoteRequestsRequestAcceptLanguage>,
     *   authorizedPersonId?: ?string,
     *   birthdate?: ?DateTime,
     *   carSequenceNumber?: ?string,
     *   customNumber?: ?string,
     *   makerCode?: ?int,
     *   modelCode?: ?int,
     *   bodyTypeCode?: ?int,
     *   isOwnershipTransfer?: ?bool,
     *   currentCarOwnerId?: ?string,
     *   carModelYear?: ?int,
     *   startDate?: ?DateTime,
     *   drivers?: ?array<PostQuoteRequestsRequestDriversItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->acceptLanguage = $values['acceptLanguage'] ?? null;
        $this->otp = $values['otp'];
        $this->ownerId = $values['ownerId'];
        $this->authorizedPersonId = $values['authorizedPersonId'] ?? null;
        $this->email = $values['email'];
        $this->phone = $values['phone'];
        $this->birthdate = $values['birthdate'] ?? null;
        $this->carSequenceNumber = $values['carSequenceNumber'] ?? null;
        $this->customNumber = $values['customNumber'] ?? null;
        $this->makerCode = $values['makerCode'] ?? null;
        $this->modelCode = $values['modelCode'] ?? null;
        $this->bodyTypeCode = $values['bodyTypeCode'] ?? null;
        $this->isOwnershipTransfer = $values['isOwnershipTransfer'] ?? null;
        $this->currentCarOwnerId = $values['currentCarOwnerId'] ?? null;
        $this->carEstimatedCost = $values['carEstimatedCost'];
        $this->carModelYear = $values['carModelYear'] ?? null;
        $this->startDate = $values['startDate'] ?? null;
        $this->drivers = $values['drivers'] ?? null;
    }
}
