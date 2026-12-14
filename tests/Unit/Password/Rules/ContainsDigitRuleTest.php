<?php

declare(strict_types=1);

namespace Tests\Unit\Password\Rules;

use App\Password\Rules\ContainsDigitRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ContainsDigitRuleTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function satisfyingPasswords(): iterable
    {
        yield 'single digit' => ['abc1'];
        yield 'only digits' => ['12345678'];
        yield 'digit at start' => ['9password'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function violatingPasswords(): iterable
    {
        yield 'empty string' => [''];
        yield 'letters only' => ['password'];
        yield 'specials only' => ['!@#$%^&*'];
    }

    #[DataProvider('satisfyingPasswords')]
    public function test_is_satisfied_by_matching_password(string $password): void
    {
        // Arrange
        $rule = new ContainsDigitRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertTrue($isSatisfied);
    }

    #[DataProvider('violatingPasswords')]
    public function test_is_not_satisfied_by_non_matching_password(string $password): void
    {
        // Arrange
        $rule = new ContainsDigitRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertFalse($isSatisfied);
    }

    public function test_exposes_name_and_polish_message(): void
    {
        // Arrange
        $rule = new ContainsDigitRule;

        // Act
        $name = $rule->name();
        $message = $rule->message();

        // Assert
        $this->assertSame('digit', $name);
        $this->assertSame('Hasło musi zawierać cyfrę', $message);
    }
}
