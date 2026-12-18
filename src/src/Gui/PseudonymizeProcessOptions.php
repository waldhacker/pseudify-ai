<?php

declare(strict_types=1);

/*
 * This file is part of the pseudify database pseudonymizer project
 * - (c) 2025 waldhacker UG (haftungsbeschränkt)
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Waldhacker\Pseudify\Core\Gui;

/**
 * CLI suffix for GUI-started pseudonymize processes.
 *
 * @internal
 */
class PseudonymizeProcessOptions
{
    public static function cliSuffix(string $databasePlatformClass): string
    {
        if (str_contains(strtolower($databasePlatformClass), 'sqlite')) {
            return '-v';
        }

        return '-v --parallel --concurrency 100';
    }
}
