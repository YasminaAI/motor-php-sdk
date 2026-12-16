<?php

namespace Yasminaai\EmbedSessions\Requests;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Utils\File;

class PostEmbedSessionsIdPhotosRequest extends JsonSerializableType
{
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
        $this->front = $values['front'];
        $this->back = $values['back'];
        $this->right = $values['right'];
        $this->left = $values['left'];
        $this->chassis = $values['chassis'];
    }
}
