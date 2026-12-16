<?php

namespace Yasminaai\Quotes\Requests;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use Yasminaai\Utils\File;

class PostQuoteRequestsIdAttachmentsRequest extends JsonSerializableType
{
    /**
     * @var string $quotePriceId The quote price the customer selected, from POST /quote-requests. Must belong to a comprehensive quote.
     */
    #[JsonProperty('quote_price_id')]
    public string $quotePriceId;

    /**
     * @var File $front
     */
    public File $front;

    /**
     * @var File $back
     */
    public File $back;

    /**
     * @var File $right
     */
    public File $right;

    /**
     * @var File $left
     */
    public File $left;

    /**
     * @var File $chassis
     */
    public File $chassis;

    /**
     * @param array{
     *   quotePriceId: string,
     *   front: File,
     *   back: File,
     *   right: File,
     *   left: File,
     *   chassis: File,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->quotePriceId = $values['quotePriceId'];
        $this->front = $values['front'];
        $this->back = $values['back'];
        $this->right = $values['right'];
        $this->left = $values['left'];
        $this->chassis = $values['chassis'];
    }
}
