<?php

declare(strict_types=1);

namespace Tests\Unit\Password;

use App\Password\PasswordStrength;
use App\Password\PasswordStrengthChecker;
use App\Password\Rules\ContainsDigitRule;
use App\Password\Rules\ContainsLowercaseRule;
use App\Password\Rules\ContainsSpecialCharRule;
use App\Password\Rules\ContainsUppercaseRule;
use App\Password\Rules\MinLengthRule;
use App\Password\Rules\PasswordRule;
use ArrayIterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PasswordStrengthCheckerTest extends TestCase
{
    /**
     * @return iterable<string, array{string, PasswordStrength, int, list<string>}>
     */
    public static function passwordsWithExpectedResult(): iterable
    {
        yield 'weak - only lowercase and short' => ['abc', PasswordStrength::Weak, 1, ['min_length', 'digit', 'uppercase', 'special_char']];
        yield 'weak - two rules satisfied' => ['abcdefgh', PasswordStrength::Weak, 2, ['digit', 'uppercase', 'special_char']];
        yield 'medium - three rules satisfied' => ['abcdefg1', PasswordStrength::Medium, 3, ['uppercase', 'special_char']];
        yield 'medium - four rules satisfied' => ['Abcdefg1', PasswordStrength::Medium, 4, ['special_char']];
        yield 'strong - all rules satisfied' => ['Abcdef1!', PasswordStrength::Strong, 5, []];
    }

    #[DataProvider('passwordsWithExpectedResult')]
    public function test_classifies_password_strength_by_number_of_satisfied_rules(
        string $password,
        PasswordStrength $expectedStrength,
        int $expectedScore,
        array $expectedFailedRuleNames,
    ): void {
        // Arrange
        $checker = $this->createDefaultChecker();

        // Act
        $result = $checker->check($password);

        // Assert
        $this->assertSame($expectedStrength, $result->strength);
        $this->assertSame($expectedScore, $result->score);
        $this->assertSame($expectedFailedRuleNames, $this->ruleNames($result->failedRules));
    }

    public function test_empty_password_fails_every_rule(): void
    {
        // Arrange
        $checker = $this->createDefaultChecker();

        // Act
        $result = $checker->check('');

        // Assert
        $this->assertSame(PasswordStrength::Weak, $result->strength);
        $this->assertSame(0, $result->score);
        $this->assertSame(
            ['min_length', 'digit', 'lowercase', 'uppercase', 'special_char'],
            $this->ruleNames($result->failedRules),
        );
    }

    public function test_accepts_rules_as_traversable(): void
    {
        // Arrange
        $checker = new PasswordStrengthChecker(new ArrayIterator([
            'digit' => new ContainsDigitRule,
            'lowercase' => new ContainsLowercaseRule,
        ]));

        // Act
        $result = $checker->check('abc');

        // Assert
        $this->assertSame(1, $result->score);
        $this->assertSame(['digit'], $this->ruleNames($result->failedRules));
    }

    private function createDefaultChecker(): PasswordStrengthChecker
    {
        return new PasswordStrengthChecker([
            new MinLengthRule,
            new ContainsDigitRule,
            new ContainsLowercaseRule,
            new ContainsUppercaseRule,
            new ContainsSpecialCharRule,
        ]);
    }

    /**
     * @param  list<PasswordRule>  $rules
     * @return list<string>
     */
    private function ruleNames(array $rules): array
    {
        return array_map(static fn (PasswordRule $rule): string => $rule->name(), $rules);
    }
}
