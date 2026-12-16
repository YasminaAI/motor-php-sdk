<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use DateTime;
use Yasminaai\Core\Types\Date;

class EmbedSession extends JsonSerializableType
{
    /**
     * @var ?int $id The session id, for reading it back later.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?int $quoteRequestId The quote request the embed was opened on. Yours to keep; you never send it back.
     */
    #[JsonProperty('quote_request_id')]
    public ?int $quoteRequestId;

    /**
     * @var ?value-of<EmbedSessionPlatform> $platform What the session was opened for.
     */
    #[JsonProperty('platform')]
    public ?string $platform;

    /**
     * @var ?string $embedUrl Put this in an iframe or a WebView. Belongs to one customer and expires after an hour.
     */
    #[JsonProperty('embed_url')]
    public ?string $embedUrl;

    /**
     * @var ?DateTime $expiresAt When the URL stops working.
     */
    #[JsonProperty('expires_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $expiresAt;

    /**
     * @param array{
     *   id?: ?int,
     *   quoteRequestId?: ?int,
     *   platform?: ?value-of<EmbedSessionPlatform>,
     *   embedUrl?: ?string,
     *   expiresAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->quoteRequestId = $values['quoteRequestId'] ?? null;
        $this->platform = $values['platform'] ?? null;
        $this->embedUrl = $values['embedUrl'] ?? null;
        $this->expiresAt = $values['expiresAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
