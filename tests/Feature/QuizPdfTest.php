<?php

namespace Tests\Feature;

use App\Models\BodyQuiz;
use Database\Seeders\PlatformSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_quiz_pdf_downloads_as_a_pdf(): void
    {
        $this->seed(PlatformSeeder::class);

        $quiz = BodyQuiz::query()->create([
            'goals' => ['lose'],
            'weight_kg' => 80,
            'height_ft' => 5,
            'height_in' => 10,
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'activity_level' => 'sedentary',
            'bmr' => 1736,
            'tdee' => 2083,
            'calorie_target' => 1633,
            'recommended_goal' => 'cut',
        ]);

        $response = $this->get(route('quiz.pdf', $quiz));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertStringContainsString('Something-Light-1633-kcal.pdf', (string) $response->headers->get('content-disposition'));
    }
}
