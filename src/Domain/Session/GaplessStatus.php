<?php

declare(strict_types=1);

namespace SensioLabs\Live2Vod\Api\Domain\Session;

use OskarStark\Enum\Trait\Comparable;
use OskarStark\Enum\Trait\ToArray;

/**
 * Lifecycle of the gapless recording of a session, which spans from the `markIn` of the
 * first clip to the `markOut` of the last clip.
 */
enum GaplessStatus: string
{
    use Comparable;
    use ToArray;

    case NEW = 'new';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case ERROR = 'error';
}
