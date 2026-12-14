<?php

declare(strict_types=1);

namespace Tests\Unit\Password\Rules;

use App\Password\Rules\ContainsLowercaseRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ContainsLowercaseRuleTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function satisfyingPasswords(): iterable
    {
        yield 'ascii lowercase' => ['ABCd'];
        yield 'polish lowercase' => ['ABCą'];
        yield 'only lowercase' => ['password'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function violatingPasswords(): iterable
    {
        yield 'empty string' => [''];
        yield 'uppercase only' => ['PASSWORD'];
        yield 'digits and specials' => ['1234!@#$'];
    }

    #[DataProvider('satisfyingPasswords')]
    public function test_is_satisfied_by_matching_password(string $password): void
    {
        // Arrange
        $rule = new ContainsLowercaseRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertTrue($isSatisfied);
    }

    #[DataProvider('violatingPasswords')]
    public function test_is_not_satisfied_by_non_matching_password(string $password): void
    {
        // Arrange
        $rule = new ContainsLowercaseRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertFalse($isSatisfied);
    }

    public function test_exposes_name_and_polish_message(): void
    {
        // Arrange
        $rule = new ContainsLowercaseRule;

        // Act
        $name = $rule->name();
        $message = $rule->message();

        // Assert
        $this->assertSame('lowercase', $name);
        $this->assertSame('Hasło musi zawierać małą literę', $message);
    }
}
