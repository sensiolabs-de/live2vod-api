<?php

declare(strict_types=1);

namespace SensioLabs\Live2Vod\Api\Domain\Marker;

use SensioLabs\Live2Vod\Api\Domain\Identifier\MarkerId;
use Safe\DateTimeImmutable;
use Webmozart\Assert\Assert;

/**
 * A marker as it is sent with the clip webhooks. Live2VOD does not interpret the
 * name, it is up to the receiver to decide what a marker means.
 */
final readonly class Marker
{
    public function __construct(
        public MarkerId $id,
        public Type $type,
        public string $name,
        public \DateTimeImmutable $in,
        public ?\DateTimeImmutable $out = null,
        public ?string $title = null,
        public ?string $description = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        Assert::keyExists($data, 'id');
        Assert::string($data['id']);
        Assert::keyExists($data, 'type');
        Assert::string($data['type']);
        Assert::keyExists($data, 'name');
        Assert::string($data['name']);
        Assert::keyExists($data, 'in');
        Assert::string($data['in']);

        $out = $data['out'] ?? null;
        Assert::nullOrString($out);

        $title = $data['title'] ?? null;
        Assert::nullOrString($title);

        $description = $data['description'] ?? null;
        Assert::nullOrString($description);

        return new self(
            id: new MarkerId($data['id']),
            type: Type::from($data['type']),
            name: $data['name'],
            in: new DateTimeImmutable($data['in']),
            out: null !== $out ? new DateTimeImmutable($out) : null,
            title: $title,
            description: $description,
        );
    }

    public function isNamed(string $name): bool
    {
        return $this->name === $name;
    }
}
