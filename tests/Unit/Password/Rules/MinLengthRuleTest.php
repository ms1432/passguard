<?php

declare(strict_types=1);

namespace Tests\Unit\Password\Rules;

use App\Password\Rules\MinLengthRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MinLengthRuleTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function satisfyingPasswords(): iterable
    {
        yield 'exactly eight characters' => ['abcdefgh'];
        yield 'longer password' => ['abcdefghijkl'];
        yield 'eight multibyte characters' => ['zażółćgę'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function violatingPasswords(): iterable
    {
        yield 'empty string' => [''];
        yield 'seven characters' => ['abcdefg'];
        yield 'seven multibyte characters' => ['zażółćg'];
    }

    #[DataProvider('satisfyingPasswords')]
    public function test_is_satisfied_by_matching_password(string $password): void
    {
        // Arrange
        $rule = new MinLengthRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertTrue($isSatisfied);
    }

    #[DataProvider('violatingPasswords')]
    public function test_is_not_satisfied_by_non_matching_password(string $password): void
    {
        // Arrange
        $rule = new MinLengthRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertFalse($isSatisfied);
    }

    public function test_exposes_name_and_polish_message(): void
    {
        // Arrange
        $rule = new MinLengthRule;

        // Act
        $name = $rule->name();
        $message = $rule->message();

        // Assert
        $this->assertSame('min_length', $name);
        $this->assertSame('Hasło musi mieć co najmniej 8 znaków', $message);
    }
}
