<?php

namespace Yasminaai\EmbedSessions\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use DateTime;
use Yasminaai\Core\Types\Date;

class GetEmbedSessionsIdResponse extends JsonSerializableType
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
     * @var ?value-of<GetEmbedSessionsIdResponsePlatform> $platform What the session was opened for.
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
     * @var ?string $parentOrigin The site allowed to frame it. Null for a webview.
     */
    #[JsonProperty('parent_origin')]
    public ?string $parentOrigin;

    /**
     * @var ?string $deepLink Where the app is reopened. Null for the web.
     */
    #[JsonProperty('deep_link')]
    public ?string $deepLink;

    /**
     * @var ?string $locale
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @var ?bool $expired Whether the URL has stopped working.
     */
    #[JsonProperty('expired')]
    public ?bool $expired;

    /**
     * @var ?DateTime $firstOpenedAt When the customer first opened it, if they have.
     */
    #[JsonProperty('first_opened_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $firstOpenedAt;

    /**
     * @var ?string $redirectUrl Where the customer is redirected after paying. Null when not supplied.
     */
    #[JsonProperty('redirect_url')]
    public ?string $redirectUrl;

    /**
     * @param array{
     *   id?: ?int,
     *   quoteRequestId?: ?int,
     *   platform?: ?value-of<GetEmbedSessionsIdResponsePlatform>,
     *   embedUrl?: ?string,
     *   expiresAt?: ?DateTime,
     *   parentOrigin?: ?string,
     *   deepLink?: ?string,
     *   locale?: ?string,
     *   expired?: ?bool,
     *   firstOpenedAt?: ?DateTime,
     *   redirectUrl?: ?string,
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
        $this->parentOrigin = $values['parentOrigin'] ?? null;
        $this->deepLink = $values['deepLink'] ?? null;
        $this->locale = $values['locale'] ?? null;
        $this->expired = $values['expired'] ?? null;
        $this->firstOpenedAt = $values['firstOpenedAt'] ?? null;
        $this->redirectUrl = $values['redirectUrl'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
