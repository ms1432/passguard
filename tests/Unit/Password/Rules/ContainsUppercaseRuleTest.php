<?php

declare(strict_types=1);

namespace Tests\Unit\Password\Rules;

use App\Password\Rules\ContainsUppercaseRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ContainsUppercaseRuleTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function satisfyingPasswords(): iterable
    {
        yield 'ascii uppercase' => ['abcD'];
        yield 'polish uppercase' => ['abcŁ'];
        yield 'only uppercase' => ['PASSWORD'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function violatingPasswords(): iterable
    {
        yield 'empty string' => [''];
        yield 'lowercase only' => ['password'];
        yield 'digits and specials' => ['1234!@#$'];
    }

    #[DataProvider('satisfyingPasswords')]
    public function test_is_satisfied_by_matching_password(string $password): void
    {
        // Arrange
        $rule = new ContainsUppercaseRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertTrue($isSatisfied);
    }

    #[DataProvider('violatingPasswords')]
    public function test_is_not_satisfied_by_non_matching_password(string $password): void
    {
        // Arrange
        $rule = new ContainsUppercaseRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertFalse($isSatisfied);
    }

    public function test_exposes_name_and_polish_message(): void
    {
        // Arrange
        $rule = new ContainsUppercaseRule;

        // Act
        $name = $rule->name();
        $message = $rule->message();

        // Assert
        $this->assertSame('uppercase', $name);
        $this->assertSame('Hasło musi zawierać wielką literę', $message);
    }
}
