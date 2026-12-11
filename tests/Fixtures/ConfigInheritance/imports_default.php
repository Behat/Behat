<?php

declare(strict_types=1);

use Behat\Config\Config;
use Behat\Config\Extension;
use Behat\Config\Profile;

return (new Config())
    ->import('imports_default.dist.php')
    ->withProfile(
        (new Profile('default'))
            ->withExtension(
                new Extension('custom_extension.php', [
                    'param1' => 'val2',
                ])
            )
    )
    ->withProfile(
        (new Profile('custom_profile'))
            ->withExtension(
                new Extension('custom_extension.php', [
                    'param3' => 'val3',
                ])
            )
    );
