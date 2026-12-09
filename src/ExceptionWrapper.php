<?php

declare(strict_types=1);

namespace PetrKnap\Shorts;

use Throwable;

/**
 * @deprecated use {@link https://github.com/petrknap/php-exception-helpers}
 */
trait ExceptionWrapper
{
    public function __construct(Throwable $reason)
    {
        parent::__construct(
            message: $reason->getMessage(),
            code: $reason->getCode(),
            previous: $reason,
        );
    }
}
