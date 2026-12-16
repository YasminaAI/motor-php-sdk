<?php

namespace Yasminaai\EmbedSessions\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use Yasminaai\Core\Types\ArrayType;

class PostEmbedSessionsIdPhotosResponse extends JsonSerializableType
{
    /**
     * @var ?int $id The session id.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?int $quoteRequestId The quote request the photos were stored on.
     */
    #[JsonProperty('quote_request_id')]
    public ?int $quoteRequestId;

    /**
     * @var ?array<string, mixed> $attachments The stored photo URLs, keyed by position.
     */
    #[JsonProperty('attachments'), ArrayType(['string' => 'mixed'])]
    public ?array $attachments;

    /**
     * @param array{
     *   id?: ?int,
     *   quoteRequestId?: ?int,
     *   attachments?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->quoteRequestId = $values['quoteRequestId'] ?? null;
        $this->attachments = $values['attachments'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
