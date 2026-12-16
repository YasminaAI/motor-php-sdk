<?php

namespace Yasminaai\Quotes\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use Yasminaai\Core\Types\ArrayType;

class PostQuoteRequestsIdAttachmentsResponse extends JsonSerializableType
{
    /**
     * @var ?array<string, mixed> $attachments The stored photo URLs, keyed by position.
     */
    #[JsonProperty('attachments'), ArrayType(['string' => 'mixed'])]
    public ?array $attachments;

    /**
     * @var ?bool $alreadyRegistered True when the provider already held photos for this vehicle from an earlier upload and kept them. Nothing to act on — the quote is ready for the payment OTP either way.
     */
    #[JsonProperty('already_registered')]
    public ?bool $alreadyRegistered;

    /**
     * @param array{
     *   attachments?: ?array<string, mixed>,
     *   alreadyRegistered?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->attachments = $values['attachments'] ?? null;
        $this->alreadyRegistered = $values['alreadyRegistered'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
