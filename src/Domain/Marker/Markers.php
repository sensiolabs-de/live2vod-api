<?php

declare(strict_types=1);

namespace SensioLabs\Live2Vod\Api\Domain\Marker;

use SensioLabs\Live2Vod\Api\Domain\Collection;
use Webmozart\Assert\Assert;

/**
 * @extends Collection<Marker>
 */
final readonly class Markers extends Collection
{
    public function __construct(Marker ...$markers)
    {
        parent::__construct(array_values($markers));
    }

    /**
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $markers = [];

        foreach ($data as $marker) {
            Assert::isArray($marker);
            $markers[] = Marker::fromArray($marker);
        }

        return new self(...$markers);
    }

    public function withName(string $name): self
    {
        return new self(...array_filter(
            $this->all(),
            static fn (Marker $marker): bool => $marker->isNamed($name),
        ));
    }

    public function first(): ?Marker
    {
        return $this->all()[0] ?? null;
    }
}
