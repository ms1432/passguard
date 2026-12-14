<?php

declare(strict_types=1);

namespace Tests\Unit\Password;

use App\Password\PasswordGenerator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Random\Engine\Mt19937;
use Random\Randomizer;

final class PasswordGeneratorTest extends TestCase
{
    private const int SEED = 42;

    /**
     * @return iterable<string, array{int}>
     */
    public static function validLengths(): iterable
    {
        yield 'minimum length 8' => [8];
        yield 'default length 16' => [16];
        yield 'maximum length 64' => [64];
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function invalidLengths(): iterable
    {
        yield 'below minimum' => [7];
        yield 'above maximum' => [65];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function requiredCharacterClasses(): iterable
    {
        yield 'lowercase letter' => ['/[a-z]/'];
        yield 'uppercase letter' => ['/[A-Z]/'];
        yield 'digit' => ['/[0-9]/'];
        yield 'special character' => ['/[!@#$%^&*()\-_=+\[\]{};:,.?]/'];
    }

    #[DataProvider('validLengths')]
    public function test_generates_password_of_requested_length(int $length): void
    {
        // Arrange
        $generator = $this->createSeededGenerator(self::SEED);

        // Act
        $password = $generator->generate($length);

        // Assert
        $this->assertSame($length, strlen($password));
    }

    public function test_generates_sixteen_characters_by_default(): void
    {
        // Arrange
        $generator = $this->createSeededGenerator(self::SEED);

        // Act
        $password = $generator->generate();

        // Assert
        $this->assertSame(16, strlen($password));
    }

    #[DataProvider('requiredCharacterClasses')]
    public function test_shortest_password_contains_every_required_character_class(string $pattern): void
    {
        // Arrange
        $generator = $this->createSeededGenerator(self::SEED);

        // Act
        $password = $generator->generate(8);

        // Assert
        $this->assertMatchesRegularExpression($pattern, $password);
    }

    public function test_same_seed_produces_identical_password(): void
    {
        // Arrange
        $firstGenerator = $this->createSeededGenerator(self::SEED);
        $secondGenerator = $this->createSeededGenerator(self::SEED);

        // Act
        $firstPassword = $firstGenerator->generate(32);
        $secondPassword = $secondGenerator->generate(32);

        // Assert
        $this->assertSame($firstPassword, $secondPassword);
    }

    public function test_different_seeds_produce_different_passwords(): void
    {
        // Arrange
        $firstGenerator = $this->createSeededGenerator(1);
        $secondGenerator = $this->createSeededGenerator(2);

        // Act
        $firstPassword = $firstGenerator->generate(32);
        $secondPassword = $secondGenerator->generate(32);

        // Assert
        $this->assertNotSame($firstPassword, $secondPassword);
    }

    #[DataProvider('invalidLengths')]
    public function test_rejects_length_outside_allowed_range(int $length): void
    {
        // Arrange
        $generator = $this->createSeededGenerator(self::SEED);

        // Assert (oczekiwany wyjątek)
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Password length must be between 8 and 64.');

        // Act
        $generator->generate($length);
    }

    private function createSeededGenerator(int $seed): PasswordGenerator
    {
        return new PasswordGenerator(new Randomizer(new Mt19937($seed)));
    }
}
