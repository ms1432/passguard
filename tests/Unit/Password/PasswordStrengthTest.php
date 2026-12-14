<?php

declare(strict_types=1);

namespace Tests\Unit\Password;

use App\Password\PasswordStrength;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PasswordStrengthTest extends TestCase
{
    /**
     * @return iterable<string, array{int, PasswordStrength}>
     */
    public static function scoreThresholds(): iterable
    {
        yield 'score 0 is weak' => [0, PasswordStrength::Weak];
        yield 'score 2 is weak' => [2, PasswordStrength::Weak];
        yield 'score 3 is medium' => [3, PasswordStrength::Medium];
        yield 'score 4 is medium' => [4, PasswordStrength::Medium];
        yield 'score 5 is strong' => [5, PasswordStrength::Strong];
    }

    #[DataProvider('scoreThresholds')]
    public function test_maps_score_to_strength_level(int $score, PasswordStrength $expectedStrength): void
    {
        // Arrange
        // (brak – wynik przekazywany z dostawcy danych)

        // Act
        $strength = PasswordStrength::fromScore($score);

        // Assert
        $this->assertSame($expectedStrength, $strength);
    }
}
