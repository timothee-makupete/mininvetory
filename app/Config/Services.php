<?php

declare(strict_types=1);

namespace Config;

use App\Services\AuthService;
use App\Services\JwtService;
use App\Services\TenantContext;
use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function tenant(bool $getShared = true): TenantContext
    {
        if ($getShared) {
            return static::getSharedInstance('tenant');
        }

        return new TenantContext();
    }

    public static function jwt(bool $getShared = true): JwtService
    {
        if ($getShared) {
            return static::getSharedInstance('jwt');
        }

        return new JwtService();
    }

    public static function auth(bool $getShared = true): AuthService
    {
        if ($getShared) {
            return static::getSharedInstance('auth');
        }

        return new AuthService();
    }
}
