<?php

namespace App\Libraries;

use CodeIgniter\Debug\Exceptions;

/**
 * Custom Exceptions wrapper to maintain PHP 8.6 compatibility with
 * CodeIgniter 4.7's SessionHandlerInterface create_sid() forward-compat warning.
 */
class ShopEaseExceptions extends Exceptions
{
    public function errorHandler(int $severity, string $message, ?string $file = null, ?int $line = null)
    {
        if (
            $severity === E_WARNING
            && str_contains($message, 'SessionHandlerInterface')
            && str_contains($message, 'required in PHP 9.0')
        ) {
            return true;
        }

        return parent::errorHandler($severity, $message, $file, $line);
    }
}
