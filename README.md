# Bright Nucleus Invoker Component

[![Latest Stable Version](https://poser.pugx.org/brightnucleus/invoker/v/stable)](https://packagist.org/packages/brightnucleus/invoker)
[![Total Downloads](https://poser.pugx.org/brightnucleus/invoker/downloads)](https://packagist.org/packages/brightnucleus/invoker)
[![License](https://poser.pugx.org/brightnucleus/invoker/license)](https://packagist.org/packages/brightnucleus/invoker)

Function and method invoking traits that match named arguments in the right order.

## Installation

The best way to use this component is through Composer:

```BASH
composer require brightnucleus/invoker
```

## Usage

Pass arguments by parameter name. Functions, methods and constructors ignore
numeric keys and unknown names. Omitting an optional parameter uses its
default. Passing an explicit `null` overrides that default. A missing required
argument raises `BrightNucleus\Exception\InvalidArgumentException`.

Gettext is optional. Invoker uses `_()` to translate exception messages when
available and otherwise uses the original English messages.

## Contributing

All feedback / bug reports / pull requests are welcome.

## License

Copyright (c) 2016 Alain Schlesser, Bright Nucleus

This code is licensed under the [MIT License](LICENSE).
