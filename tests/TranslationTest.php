<?php

namespace BrightNucleus\Invoker\Tests;

final class TranslationTest extends TestCase
{
    /**
     * @dataProvider translations
     */
    public function testMessagesWithoutGettext(string $mode, string $expected): void
    {
        // Isolate both the disabled gettext alias and the application translator.
        $process = proc_open(
            [PHP_BINARY, '-d', 'disable_functions=_', __DIR__ . '/Fixtures/translation.php', $mode],
            [1 => ['pipe', 'w']],
            $pipes
        );
        self::assertIsResource($process);
        $message = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        self::assertSame(0, proc_close($process));
        self::assertSame($expected, $message);
    }

    public static function translations(): array
    {
        return [
            ['fallback', 'Failed to invoke method "fail" of class "Example". Reason: failure'],
            ['translated', 'failure (Example::fail)'],
            ['late', "Global: Missing valid function to invoke.\nfailure (Example::fail)"],
        ];
    }
}
