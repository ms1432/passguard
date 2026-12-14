<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class HomePageTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function keyElementIds(): iterable
    {
        yield 'password input' => ['password-input'];
        yield 'visibility toggle' => ['toggle-visibility'];
        yield 'check button' => ['check-button'];
        yield 'length input' => ['length-input'];
        yield 'generate button' => ['generate-button'];
        yield 'result box' => ['result-box'];
        yield 'failed rules list' => ['failed-rules'];
        yield 'error box' => ['error-box'];
    }

    public function test_home_page_returns_200_with_polish_title(): void
    {
        // Arrange
        // (brak – stały endpoint)

        // Act
        $response = $this->get('/');

        // Assert
        $response->assertOk();
        $response->assertSee('<title>Siła hasła</title>', false);
    }

    #[DataProvider('keyElementIds')]
    public function test_home_page_renders_key_ui_element(string $elementId): void
    {
        // Arrange
        $expectedAttribute = sprintf('id="%s"', $elementId);

        // Act
        $response = $this->get('/');

        // Assert
        $response->assertOk();
        $response->assertSee($expectedAttribute, false);
    }

    public function test_length_input_has_allowed_range_and_default_value(): void
    {
        // Arrange
        $expectedInput = '<input type="number" id="length-input" min="8" max="64" value="16">';

        // Act
        $response = $this->get('/');

        // Assert
        $response->assertSee($expectedInput, false);
    }

    public function test_password_input_is_masked_by_default(): void
    {
        // Arrange
        $expectedInput = '<input type="password" id="password-input"';

        // Act
        $response = $this->get('/');

        // Assert
        $response->assertSee($expectedInput, false);
    }
}
