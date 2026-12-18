<?php

namespace BrightNucleus\Invoker;

use BrightNucleus\Exception\InvalidArgumentException;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

if (function_exists('_')) {
    throw new \RuntimeException('Expected the global gettext alias to be disabled.');
}

if (($_SERVER['argv'][1] ?? '') === 'translated') {
    require __DIR__ . '/translator.php';
}

$invoker = new class {
    use MethodInvokerTrait;

    public function run(): void
    {
        $this->invokeMethod($this, 'fail');
    }

    public function fail(): void
    {
        throw new \RuntimeException('failure');
    }
};

try {
    $invoker->run();
} catch (InvalidArgumentException $exception) {
    echo str_replace(get_class($invoker), 'Example', $exception->getMessage());
}
