<?php

declare(strict_types=1);

namespace SensioLabs\Live2Vod\Api\Domain\Identifier\Traits;

trait IdTrait
{
    /**
     * @return non-decimal-int-string&non-empty-string
     */
    public function __toString(): string
    {
        // Ulid stores its value in Base32 already, see Ulid::toBase32()
        return parent::__toString();
    }
}
