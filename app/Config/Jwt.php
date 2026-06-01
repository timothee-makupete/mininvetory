<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Jwt extends BaseConfig
{
    public string $secret = '';

    public int $expire = 86400;

    public function __construct()
    {
        parent::__construct();

        $this->secret = (string) env('jwt.secret', $this->secret);
        $this->expire = (int) env('jwt.expire', (string) $this->expire);
    }
}
