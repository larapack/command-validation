<?php

namespace Larapack\CommandValidation\Tests;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\Kernel;
use Larapack\CommandValidation\Validateable;

class ValidateableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app[Kernel::class]->registerCommand(new AgeCommand());
    }

    public function testAValidAnswerIsAcceptedRightAway()
    {
        $this->artisan('age')
            ->expectsQuestion('What is your age?', '30')
            ->expectsOutput('So you are 30 years old.')
            ->assertExitCode(0);
    }

    public function testItAsksAgainAndShowsTheErrorUntilTheAnswerIsValid()
    {
        $this->artisan('age')
            ->expectsQuestion('What is your age?', 'old')
            ->expectsOutput('Age [old] is not numeric.')
            ->expectsQuestion('What is your age?', 'very old')
            ->expectsOutput('Age [very old] is not numeric.')
            ->expectsQuestion('What is your age?', '42')
            ->expectsOutput('So you are 42 years old.')
            ->assertExitCode(0);
    }

    public function testReturningFalseAsksAgainWithoutAMessage()
    {
        $this->artisan('age', ['--strict' => true])
            ->expectsQuestion('What is your age?', '-1')
            ->expectsQuestion('What is your age?', '18')
            ->expectsOutput('So you are 18 years old.')
            ->assertExitCode(0);
    }
}

class AgeCommand extends Command
{
    use Validateable;

    protected $signature = 'age {--strict}';

    public function handle()
    {
        $age = $this->validate(function () {
            return $this->ask('What is your age?');
        }, function ($value) {
            if ($this->option('strict')) {
                return is_numeric($value) && $value >= 0;
            }

            if (! is_numeric($value)) {
                return "Age [{$value}] is not numeric.";
            }
        });

        $this->info("So you are {$age} years old.");

        return 0;
    }
}
