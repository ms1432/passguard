<?php

declare(strict_types=1);

namespace Tests\Unit\Password\Rules;

use App\Password\Rules\ContainsSpecialCharRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ContainsSpecialCharRuleTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function satisfyingPasswords(): iterable
    {
        yield 'exclamation mark' => ['abc!'];
        yield 'underscore' => ['abc_def'];
        yield 'emoji' => ['abc😀'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function violatingPasswords(): iterable
    {
        yield 'empty string' => [''];
        yield 'letters and digits' => ['Password123'];
        yield 'whitespace only' => ['abc def'];
    }

    #[DataProvider('satisfyingPasswords')]
    public function test_is_satisfied_by_matching_password(string $password): void
    {
        // Arrange
        $rule = new ContainsSpecialCharRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertTrue($isSatisfied);
    }

    #[DataProvider('violatingPasswords')]
    public function test_is_not_satisfied_by_non_matching_password(string $password): void
    {
        // Arrange
        $rule = new ContainsSpecialCharRule;

        // Act
        $isSatisfied = $rule->isSatisfiedBy($password);

        // Assert
        $this->assertFalse($isSatisfied);
    }

    public function test_exposes_name_and_polish_message(): void
    {
        // Arrange
        $rule = new ContainsSpecialCharRule;

        // Act
        $name = $rule->name();
        $message = $rule->message();

        // Assert
        $this->assertSame('special_char', $name);
        $this->assertSame('Hasło musi zawierać znak specjalny', $message);
    }
}
