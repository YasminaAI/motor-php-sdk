<?php

namespace Yasminaai\EmbedSessions\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use DateTime;
use Yasminaai\Core\Types\Date;

class PostEmbedSessionsRequestDriversItem extends JsonSerializableType
{
    /**
     * @var string $ownerId Driver's national ID (starts with 1 for Saudi nationals) or Iqama ID (starts with 2 for residents). Must be exactly 10 digits.
     */
    #[JsonProperty('owner_id')]
    public string $ownerId;

    /**
     * @var DateTime $birthdate Driver's birthdate in YYYY-MM-DD format. The calendar follows this driver's own ID, not the owner's: for a national ID (starts with 1) give the Hijri (Umm al-Qura) date printed on the ID, for example 1410-06-18; for an Iqama ID (starts with 2) give a Gregorian date. A Gregorian year sent for a Saudi ID is rejected as a date in the future.
     */
    #[JsonProperty('birthdate'), Date(Date::TYPE_DATE)]
    public DateTime $birthdate;

    /**
     * @var int $drivingPercentage Percentage of driving for this driver. Valid values are 25, 50, 75, or 100. The sum of all drivers' percentages must equal 100.
     */
    #[JsonProperty('driving_percentage')]
    public int $drivingPercentage;

    /**
     * @param array{
     *   ownerId: string,
     *   birthdate: DateTime,
     *   drivingPercentage: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->ownerId = $values['ownerId'];
        $this->birthdate = $values['birthdate'];
        $this->drivingPercentage = $values['drivingPercentage'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
