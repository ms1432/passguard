<?php

declare(strict_types=1);

namespace Tests\Unit\Password;

use App\Password\PasswordStrength;
use App\Password\Rules\ContainsDigitRule;
use App\Password\Rules\ContainsSpecialCharRule;
use App\Password\StrengthResult;
use PHPUnit\Framework\TestCase;

final class StrengthResultTest extends TestCase
{
    public function test_to_array_serializes_strength_score_and_failed_rules(): void
    {
        // Arrange
        $result = new StrengthResult(
            PasswordStrength::Medium,
            3,
            [new ContainsDigitRule, new ContainsSpecialCharRule],
        );

        // Act
        $array = $result->toArray();

        // Assert
        $this->assertSame([
            'strength' => 'medium',
            'score' => 3,
            'failed_rules' => [
                ['name' => 'digit', 'message' => 'Hasło musi zawierać cyfrę'],
                ['name' => 'special_char', 'message' => 'Hasło musi zawierać znak specjalny'],
            ],
        ], $array);
    }

    public function test_to_array_returns_empty_failed_rules_for_strong_password(): void
    {
        // Arrange
        $result = new StrengthResult(PasswordStrength::Strong, 5, []);

        // Act
        $array = $result->toArray();

        // Assert
        $this->assertSame(['strength' => 'strong', 'score' => 5, 'failed_rules' => []], $array);
    }
}
