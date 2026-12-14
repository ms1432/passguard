<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class CheckPasswordTest extends TestCase
{
    private const string ENDPOINT = '/api/password/check';

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function invalidPayloads(): iterable
    {
        yield 'missing password' => [[]];
        yield 'empty password' => [['password' => '']];
        yield 'integer instead of string' => [['password' => 12345678]];
        yield 'array instead of string' => [['password' => ['Abcdef1!']]];
        yield 'longer than 256 characters' => [['password' => str_repeat('a', 257)]];
    }

    public function test_returns_weak_result_with_failed_rules_for_weak_password(): void
    {
        // Arrange
        $payload = ['password' => 'abc'];

        // Act
        $response = $this->postJson(self::ENDPOINT, $payload);

        // Assert
        $response->assertOk();
        $response->assertExactJson([
            'strength' => 'weak',
            'score' => 1,
            'failed_rules' => [
                ['name' => 'min_length', 'message' => 'Hasło musi mieć co najmniej 8 znaków'],
                ['name' => 'digit', 'message' => 'Hasło musi zawierać cyfrę'],
                ['name' => 'uppercase', 'message' => 'Hasło musi zawierać wielką literę'],
                ['name' => 'special_char', 'message' => 'Hasło musi zawierać znak specjalny'],
            ],
        ]);
    }

    public function test_returns_medium_result_for_password_satisfying_four_rules(): void
    {
        // Arrange
        $payload = ['password' => 'Abcdefg1'];

        // Act
        $response = $this->postJson(self::ENDPOINT, $payload);

        // Assert
        $response->assertOk();
        $response->assertJsonPath('strength', 'medium');
        $response->assertJsonPath('score', 4);
        $response->assertJsonPath('failed_rules.0.name', 'special_char');
    }

    public function test_returns_strong_result_without_failed_rules_for_strong_password(): void
    {
        // Arrange
        $payload = ['password' => 'Abcdef1!'];

        // Act
        $response = $this->postJson(self::ENDPOINT, $payload);

        // Assert
        $response->assertOk();
        $response->assertJsonStructure(['strength', 'score', 'failed_rules']);
        $response->assertExactJson(['strength' => 'strong', 'score' => 5, 'failed_rules' => []]);
    }

    public function test_accepts_password_of_exactly_256_characters(): void
    {
        // Arrange
        $payload = ['password' => str_repeat('Ab1!', 64)];

        // Act
        $response = $this->postJson(self::ENDPOINT, $payload);

        // Assert
        $response->assertOk();
        $response->assertJsonPath('strength', 'strong');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    #[DataProvider('invalidPayloads')]
    public function test_returns_422_for_invalid_password_payload(array $payload): void
    {
        // Arrange
        // (dane wejściowe z dostawcy danych)

        // Act
        $response = $this->postJson(self::ENDPOINT, $payload);

        // Assert
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['password']);
    }
}
