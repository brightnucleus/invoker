<?php

namespace BrightNucleus\Invoker;

function _(string $message): string
{
    return $message === 'Failed to invoke method "%1$s" of class "%2$s". Reason: %3$s'
        ? '%3$s (%2$s::%1$s)'
        : $message;
}
