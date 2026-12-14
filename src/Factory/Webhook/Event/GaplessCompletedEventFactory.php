<?php

declare(strict_types=1);

namespace SensioLabs\Live2Vod\Api\Factory\Webhook\Event;

use Symfony\Component\Uid\Ulid;
use Zenstruck\Foundry\ArrayFactory;

final class GaplessCompletedEventFactory extends ArrayFactory
{
    /**
     * @return array<string, mixed>
     */
    protected function defaults(): array
    {
        return [
            'sessionId' => (string) new Ulid(),
            'metadata' => [],
            'assets' => [
                'streams' => [],
                'files' => [],
            ],
        ];
    }
}
