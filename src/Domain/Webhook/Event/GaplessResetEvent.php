<?php

declare(strict_types=1);

namespace SensioLabs\Live2Vod\Api\Domain\Webhook\Event;

use SensioLabs\Live2Vod\Api\Domain\Identifier\SessionId;
use Webmozart\Assert\Assert;

/**
 * The gapless recording of a session is outdated, because its clips changed after it was
 * recorded. It must not be played anymore until a new `gapless_completed` event arrives.
 */
final readonly class GaplessResetEvent implements WebhookEvent
{
    public SessionId $sessionId;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data)
    {
        Assert::keyExists($data, 'sessionId');

        $this->sessionId = new SessionId($data['sessionId']);
    }
}
