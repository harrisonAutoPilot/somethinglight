<?php

namespace App\Services;

use App\Models\BodyQuiz;
use App\Models\Plan;
use App\Support\Catalog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class QuizReport
{
    public function present(BodyQuiz $quiz): array
    {
        $quiz->loadMissing('plan');
        $goal = $quiz->recommended_goal;
        $activity = Catalog::ACTIVITIES[$quiz->activity_level];
        $muscle = in_array('muscle', $quiz->goals ?? [], true);
        $plans = $quiz->plan
            ? Plan::query()->where('slug', $quiz->plan->slug)->where('active', true)->get()
                ->sortBy(fn (Plan $plan) => $plan->schedule_scope === 'weekday' ? 0 : 1)
                ->values()
            : collect();

        return [
            'quiz' => $quiz,
            'goal' => Catalog::GOALS[$goal] ?? $goal,
            'goalNote' => Catalog::GOAL_NOTES[$goal] ?? '',
            'portion' => $this->portion($goal),
            'activity' => $activity['label'],
            'factor' => $activity['factor'],
            'asked' => collect($quiz->goals)->map(fn ($key) => Catalog::QUIZ_GOALS[$key] ?? [
                'gain' => 'Gain weight',
                'muscle' => 'Build muscle',
            ][$key] ?? $key)->implode(', '),
            'age' => $quiz->date_of_birth->age,
            'height' => $quiz->height_in > 0
                ? $quiz->height_ft.' ft '.$quiz->height_in.' in'
                : $quiz->height_ft.' ft',
            'sex' => ucfirst($quiz->gender),
            'weight' => $this->weightLabel((float) $quiz->weight_kg),
            'date' => $quiz->created_at?->timezone(config('app.timezone'))->format('j F Y') ?? now()->format('j F Y'),
            'steps' => $this->steps($quiz, $activity, $muscle),
            'plates' => $this->plates((int) $quiz->calorie_target),
            'plans' => $plans,
            'range' => $quiz->plan?->calorie_ranges[$goal] ?? null,
        ];
    }

    public function pdf(BodyQuiz $quiz): Response
    {
        return Pdf::loadView('quiz.pdf', $this->present($quiz))
            ->setPaper('a4')
            ->download('Something-Light-'.$quiz->calorie_target.'-kcal.pdf');
    }

    private function steps(BodyQuiz $quiz, array $activity, bool $muscle): array
    {
        $goal = $quiz->recommended_goal;
        $cut = $quiz->tdee - 450;

        $target = match ($goal) {
            'cut' => $cut < 1200
                ? 'Cut would take 450 kcal off the daily burn. That lands under 1,200, so the target stays at the floor.'
                : 'Cut takes 450 kcal off the daily burn.',
            'bulk' => $muscle
                ? 'Bulk adds 350 kcal, because building muscle was one of the goals.'
                : 'Bulk adds 250 kcal for a larger plate.',
            default => 'Maintain keeps the target level with the daily burn.',
        };

        return [
            ['Resting burn', 'Mifflin–St Jeor, from weight, height, age, and sex.', number_format($quiz->bmr).' kcal'],
            ['Daily burn', $activity['label'].'. Multiplied by '.$activity['factor'].'.', number_format($quiz->tdee).' kcal'],
            ['Your target', $target, number_format($quiz->calorie_target).' kcal'],
        ];
    }

    private function plates(int $target): array
    {
        $share = intdiv($target, 3);

        return [
            ['meal' => 'Breakfast', 'kcal' => $share],
            ['meal' => 'Lunch', 'kcal' => $share],
            ['meal' => 'Dinner', 'kcal' => $target - ($share * 2)],
        ];
    }

    private function weightLabel(float $kg): string
    {
        $lb = round($kg * 2.2046226218, 1);
        $kgLabel = rtrim(rtrim(number_format($kg, 1), '0'), '.');
        $lbLabel = rtrim(rtrim(number_format($lb, 1), '0'), '.');

        return $kgLabel.' kg · '.$lbLabel.' lb';
    }

    private function portion(string $goal): string
    {
        return match ($goal) {
            'cut' => 'A Something Light plate is 85% of the Something Just Right recipe. The dish stays the same.',
            'bulk' => 'A larger plate is 115% of the Something Just Right recipe. The dish stays the same.',
            default => 'A Something Just Right plate is the recipe as it is written.',
        };
    }
}
