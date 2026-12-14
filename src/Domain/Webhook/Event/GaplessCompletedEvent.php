<?php

declare(strict_types=1);

namespace SensioLabs\Live2Vod\Api\Domain\Webhook\Event;

use SensioLabs\Live2Vod\Api\Domain\Clip\Assets;
use SensioLabs\Live2Vod\Api\Domain\Identifier\SessionId;
use Webmozart\Assert\Assert;

/**
 * The gapless recording of a session, spanning from the first to the last clip, is ready.
 */
final readonly class GaplessCompletedEvent implements WebhookEvent
{
    public SessionId $sessionId;

    /**
     * @var array<string, mixed>
     */
    public array $metadata;
    public Assets $assets;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data)
    {
        Assert::keyExists($data, 'sessionId');
        Assert::keyExists($data, 'metadata');
        Assert::keyExists($data, 'assets');

        $this->sessionId = new SessionId($data['sessionId']);

        Assert::isArray($data['metadata']);
        $this->metadata = $data['metadata'];

        Assert::isArray($data['assets']);
        $this->assets = Assets::fromArray($data['assets']);
    }
}
