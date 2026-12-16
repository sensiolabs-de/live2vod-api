<?php

declare(strict_types=1);

namespace SensioLabs\Live2Vod\Api\Domain\Webhook\Event;

use SensioLabs\Live2Vod\Api\Domain\Clip\Assets;
use SensioLabs\Live2Vod\Api\Domain\Clip\Status;
use SensioLabs\Live2Vod\Api\Domain\Identifier\ClipId;
use SensioLabs\Live2Vod\Api\Domain\Identifier\SessionId;
use SensioLabs\Live2Vod\Api\Domain\Marker\Markers;
use Safe\DateTimeImmutable;
use Webmozart\Assert\Assert;

final readonly class ClipUpdatedEvent implements WebhookEvent
{
    public SessionId $sessionId;
    public ClipId $clipId;
    public Status $status;
    public int $position;
    public bool $last;
    public ?DateTimeImmutable $markIn;
    public ?DateTimeImmutable $markOut;

    /**
     * @var array<string, mixed>
     */
    public array $formData;
    public Assets $assets;
    public Markers $markers;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data)
    {
        Assert::keyExists($data, 'sessionId');
        Assert::keyExists($data, 'clipId');
        Assert::keyExists($data, 'status');
        Assert::keyExists($data, 'position');
        Assert::keyExists($data, 'last');
        Assert::keyExists($data, 'markIn');
        Assert::keyExists($data, 'markOut');
        Assert::keyExists($data, 'formData');
        Assert::keyExists($data, 'assets');

        $this->sessionId = new SessionId($data['sessionId']);
        $this->clipId = new ClipId($data['clipId']);

        Assert::string($data['status']);
        $this->status = Status::from($data['status']);

        Assert::integer($data['position']);
        $this->position = $data['position'];

        Assert::boolean($data['last']);
        $this->last = $data['last'];

        Assert::nullOrString($data['markIn']);
        $this->markIn = null !== $data['markIn'] ? new DateTimeImmutable($data['markIn']) : null;

        Assert::nullOrString($data['markOut']);
        $this->markOut = null !== $data['markOut'] ? new DateTimeImmutable($data['markOut']) : null;

        Assert::isArray($data['formData']);
        $this->formData = $data['formData'];

        Assert::isArray($data['assets']);
        $this->assets = Assets::fromArray($data['assets']);

        // Optional, so payloads of Live2VOD versions without markers can still be read.
        $markers = $data['markers'] ?? [];
        Assert::isArray($markers);
        $this->markers = Markers::fromArray($markers);
    }
}
