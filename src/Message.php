<?php

/**
 * Bright Nucleus Invoker Component.
 *
 * @package   BrightNucleus\Invoker
 * @author    Alain Schlesser <alain.schlesser@gmail.com>
 * @license   MIT
 * @link      http://www.brightnucleus.com/
 * @copyright 2015-2016 Alain Schlesser, Bright Nucleus
 */

namespace BrightNucleus\Invoker;

/** @internal */
final class Message
{
    public static function gettext(string $message): string
    {
        if (function_exists(__NAMESPACE__ . '\_') || function_exists('_')) {
            return _($message);
        }

        return $message;
    }
}
