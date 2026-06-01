<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Modules\Modules as BaseModules;

class Modules extends BaseModules
{
    public bool $enabled = true;

    public bool $discoverInComposer = true;

    public array $aliases = [];
}
