<?php

namespace BrightNucleus\Invoker;

use BrightNucleus\Exception\InvalidArgumentException;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

if (function_exists('_')) {
    throw new \RuntimeException('Expected the global gettext alias to be disabled.');
}

$invoker = new class {
    use FunctionInvokerTrait;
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

$mode = $_SERVER['argv'][1] ?? '';
if ($mode === 'late') {
    require __DIR__ . '/global-translator.php';
    try {
        $invoker->invokeFunction('');
    } catch (InvalidArgumentException $exception) {
        echo $exception->getMessage(), "\n";
    }
}

if ($mode === 'translated' || $mode === 'late') {
    require __DIR__ . '/translator.php';
}

try {
    $invoker->run();
} catch (InvalidArgumentException $exception) {
    echo str_replace(get_class($invoker), 'Example', $exception->getMessage());
}
