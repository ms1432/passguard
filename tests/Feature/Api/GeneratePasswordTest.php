<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class GeneratePasswordTest extends TestCase
{
    private const string ENDPOINT = '/api/password/generate';

    /**
     * @return iterable<string, array{int}>
     */
    public static function boundaryLengths(): iterable
    {
        yield 'minimum length 8' => [8];
        yield 'maximum length 64' => [64];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidLengths(): iterable
    {
        yield 'below minimum (7)' => ['7'];
        yield 'above maximum (65)' => ['65'];
        yield 'not a number (abc)' => ['abc'];
    }

    public function test_generates_sixteen_character_password_by_default(): void
    {
        // Arrange
        // (brak – stały endpoint bez parametrów)

        // Act
        $response = $this->getJson(self::ENDPOINT);

        // Assert
        $response->assertOk();
        $response->assertJsonStructure(['password', 'length']);
        $response->assertJsonPath('length', 16);
        $this->assertSame(16, strlen($response->json('password')));
    }

    #[DataProvider('boundaryLengths')]
    public function test_generates_password_for_boundary_length(int $length): void
    {
        // Arrange
        $uri = self::ENDPOINT.'?length='.$length;

        // Act
        $response = $this->getJson($uri);

        // Assert
        $response->assertOk();
        $response->assertJsonPath('length', $length);
        $this->assertSame($length, strlen($response->json('password')));
    }

    #[DataProvider('invalidLengths')]
    public function test_returns_422_for_invalid_length(string $length): void
    {
        // Arrange
        $uri = self::ENDPOINT.'?length='.$length;

        // Act
        $response = $this->getJson($uri);

        // Assert
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['length']);
    }

    public function test_generated_password_is_rated_strong_by_check_endpoint(): void
    {
        // Arrange
        $generatedPassword = $this->getJson(self::ENDPOINT.'?length=8')->json('password');

        // Act
        $response = $this->postJson('/api/password/check', ['password' => $generatedPassword]);

        // Assert
        $response->assertOk();
        $response->assertExactJson(['strength' => 'strong', 'score' => 5, 'failed_rules' => []]);
    }
}
