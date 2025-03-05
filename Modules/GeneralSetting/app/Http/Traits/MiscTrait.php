<?php

namespace Modules\GeneralSetting\Http\Traits;

trait MiscTrait
{
    /**
     * Mask a given string, revealing only the last 4 characters.
     *
     * @param string $input
     * @return string
     */
    public function maskString($input)
    {
        $length = strlen($input);
        if ($length <= 4) {
            return $input; // If the string is 4 or fewer characters, don't mask it
        }
        return str_repeat('*', $length - 4) . substr($input, -4);
    }

    /**
     * Generate a random string of a given length.
     *
     * @param int $length
     * @return string
     */
    public function generateRandomString($length = 10)
    {
        return substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, $length);
    }

    /**
     * Convert a given string to camel case.
     *
     * @param string $string
     * @return string
     */
    public function toCamelCase($string)
    {
        return lcfirst(str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $string))));
    }
}
