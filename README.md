# Command Validation

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/command-validation.svg?style=flat-square)](https://packagist.org/packages/larapack/command-validation)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/command-validation.svg?style=flat-square)](https://packagist.org/packages/larapack/command-validation)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/command-validation/php.svg?style=flat-square)](https://packagist.org/packages/larapack/command-validation)
[![Laravel](https://img.shields.io/badge/laravel-6%20%E2%80%93%2013-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/command-validation/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/command-validation/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/command-validation.svg?style=flat-square)](LICENSE)

Validate answers in your Artisan commands, and **keep asking until the answer is valid**.

![Command line example](resources/command-line-example.png)

## Installation

```bash
composer require larapack/command-validation
```

## Usage

Add the `Validateable` trait to your command, then wrap any question in `validate()`:

```php
use Illuminate\Console\Command;
use Larapack\CommandValidation\Validateable;

class CreateUser extends Command
{
    use Validateable;

    protected $signature = 'user:create';

    public function handle()
    {
        $age = $this->validate(function () {
            // Ask the question: ask(), secret(), choice(), anticipate()...
            return $this->ask('What is your age?');
        }, function ($value) {
            // Return a message when the value is invalid. Return nothing (or true) when it's valid.
            if (! is_numeric($value)) {
                return "Age [{$value}] is not numeric.";
            }
        });

        $this->info("So you are {$age} years old.");
    }
}
```

The validator decides what happens next:

| The validator returns | Result |
|---|---|
| `null` (nothing) or `true` | The value is valid and `validate()` returns it. |
| A string | The string is shown as a warning and the question is asked again. |
| Anything else, such as `false` | The question is asked again without a message. |

You can use Laravel's validator inside it too:

```php
function ($value) {
    $validator = Validator::make(['email' => $value], ['email' => 'required|email']);

    return $validator->fails() ? $validator->errors()->first('email') : null;
}
```

> **Tip:** on Laravel 10.17 and newer, [Laravel Prompts](https://laravel.com/docs/prompts#validation) can also validate answers, for example `text('What is your age?', validate: ...)`. This package works with any question method and every Laravel version from 6.

## Compatibility

| larapack/command-validation | Laravel | PHP |
|---|---|---|
| 1.1.x | 6 – 13 | 7.2 – 8.5 |
| 1.0.0 | 5.x | 5.5+ |

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.
