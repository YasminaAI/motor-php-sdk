<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;

/**
 * The five vehicle photos once uploaded, keyed by position. `null` until the Upload Vehicle Photos API is called.
 */
class QuoteResponseAttachments extends JsonSerializableType
{
    /**
     * @var ?string $front
     */
    #[JsonProperty('front')]
    public ?string $front;

    /**
     * @var ?string $back
     */
    #[JsonProperty('back')]
    public ?string $back;

    /**
     * @var ?string $right
     */
    #[JsonProperty('right')]
    public ?string $right;

    /**
     * @var ?string $left
     */
    #[JsonProperty('left')]
    public ?string $left;

    /**
     * @var ?string $chassis
     */
    #[JsonProperty('chassis')]
    public ?string $chassis;

    /**
     * @param array{
     *   front?: ?string,
     *   back?: ?string,
     *   right?: ?string,
     *   left?: ?string,
     *   chassis?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->front = $values['front'] ?? null;
        $this->back = $values['back'] ?? null;
        $this->right = $values['right'] ?? null;
        $this->left = $values['left'] ?? null;
        $this->chassis = $values['chassis'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
