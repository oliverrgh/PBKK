<?php

namespace Config;

use App\Libraries\ShopEaseExceptions;
use CodeIgniter\Config\BaseService;
use CodeIgniter\Debug\Exceptions;
use Config\Exceptions as ExceptionsConfig;

class Services extends BaseService
{
    public static function exceptions(
        ?ExceptionsConfig $config = null,
        bool $getShared = true,
    ): Exceptions {
        if ($getShared) {
            return static::getSharedInstance('exceptions', $config);
        }

        $config ??= config(ExceptionsConfig::class);

        return new ShopEaseExceptions($config);
    }
}
