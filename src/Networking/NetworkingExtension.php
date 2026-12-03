<?php

declare(strict_types=1);

namespace SiloKit\Networking;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the networking module: `$kit->extension('networking')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class NetworkingExtension implements Extension
{
    public static function name(): string
    {
        return 'networking';
    }
}
