<?php

namespace App\Http\Controllers;

use App\Models\BodyQuiz;
use App\Models\Meal;
use App\Services\CalorieCalculator;
use App\Services\DocumentPrinter;
use App\Services\QuizReport;
use App\Support\Catalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class QuizController extends Controller
{
    public function create(): View
    {
        return view('quiz.index');
    }

    public function store(Request $request, CalorieCalculator $calculator, QuizReport $report, DocumentPrinter $printer): RedirectResponse|BinaryFileResponse
    {
        $data = $request->validate([
            'goals' => 'required|array|min:1|max:3',
            'goals.*' => 'in:'.implode(',', array_diff(array_keys(Catalog::QUIZ_GOALS), Catalog::QUIZ_GOALS_SOON)),
            'weight' => 'required_without:weight_kg|numeric|min:1',
            'weight_unit' => 'required_with:weight|in:kg,lb',
            'weight_kg' => 'required_without:weight|numeric|min:35|max:250',
            'height_ft' => 'required|integer|min:4|max:7',
            'height_in' => 'nullable|integer|min:0|max:11',
            'date_of_birth' => 'required|date|before:-16 years',
            'gender' => 'required|in:female,male',
            'activity_level' => 'required|in:'.implode(',', array_keys(Catalog::ACTIVITIES)),
            'intent' => 'nullable|in:view,pdf',
        ]);

        $data['weight_kg'] = $this->weightInKg($data);
        $estimate = $calculator->estimate($data);
        $quiz = BodyQuiz::query()->create([
            ...collect($data)->except(['goals', 'intent', 'weight', 'weight_unit'])->all(),
            'goals' => $data['goals'],
            'height_in' => $data['height_in'] ?? 0,
            'email' => null,
            'user_id' => $request->user()?->id,
            'bmr' => $estimate['bmr'],
            'tdee' => $estimate['tdee'],
            'calorie_target' => $estimate['calorie_target'],
            'recommended_goal' => $estimate['recommended_goal'],
            'recommended_plan_id' => $estimate['recommended_plan_id'],
        ]);

        if ($request->user() && ! $request->user()->onboarded_at) {
            $request->user()->forceFill([
                'goal' => $estimate['recommended_goal'],
                'weight_kg' => $data['weight_kg'],
                'height_cm' => $estimate['height_cm'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'activity_level' => $data['activity_level'],
            ])->save();
        }

        if (($data['intent'] ?? 'view') === 'pdf') {
            return $this->download($quiz, $report, $printer);
        }

        return redirect()->route('quiz.show', $quiz);
    }

    public function show(BodyQuiz $quiz, QuizReport $report): View
    {
        return view('quiz.result', $report->present($quiz));
    }

    public function menu(BodyQuiz $quiz, QuizReport $report): View
    {
        $presented = $report->present($quiz);
        $goal = isset(Catalog::GOALS[$quiz->recommended_goal]) ? $quiz->recommended_goal : 'cut';
        $meals = Meal::query()
            ->whereIn('meal_type', ['breakfast', 'lunch', 'dinner'])
            ->get();

        $sections = collect($presented['plates'])->map(function (array $plate) use ($meals, $goal) {
            $type = strtolower($plate['meal']);
            $fitting = $meals
                ->where('meal_type', $type)
                ->filter(fn (Meal $meal) => $meal->nutritionFor($goal)['kcal'] <= $plate['kcal'])
                ->sortBy(fn (Meal $meal) => sprintf('%08.1f-%s', $meal->nutritionFor($goal)['kcal'], $meal->name))
                ->values();

            return [
                'label' => $plate['meal'],
                'kcal' => $plate['kcal'],
                'meals' => $fitting,
            ];
        });

        return view('quiz.menu', [
            'quiz' => $quiz,
            'goal' => $goal,
            'goalLabel' => $presented['goal'],
            'sections' => $sections,
        ]);
    }

    public function pdf(BodyQuiz $quiz, QuizReport $report, DocumentPrinter $printer): RedirectResponse|BinaryFileResponse
    {
        return $this->download($quiz, $report, $printer);
    }

    private function weightInKg(array $data): float
    {
        if (! isset($data['weight'])) {
            return (float) $data['weight_kg'];
        }

        $kg = ($data['weight_unit'] ?? 'kg') === 'lb'
            ? round((float) $data['weight'] * 0.45359237, 2)
            : round((float) $data['weight'], 2);

        if ($kg < 35 || $kg > 250) {
            throw ValidationException::withMessages([
                'weight' => 'Enter a weight between 35 and 250 kg, or about 77 and 551 lb.',
            ]);
        }

        return $kg;
    }

    private function download(BodyQuiz $quiz, QuizReport $report, DocumentPrinter $printer): RedirectResponse|BinaryFileResponse
    {
        try {
            $path = $report->pdf($quiz, $printer);
        } catch (\Throwable $e) {
            Log::warning('The PDF could not be prepared.', [
                'reason' => $e->getMessage(),
            ]);

            return redirect()->route('quiz.show', $quiz)->withErrors([
                'pdf' => 'The PDF could not be prepared. The result is still here.',
            ]);
        }

        return response()->download($path, 'Something-Light-'.$quiz->calorie_target.'-kcal.pdf')->deleteFileAfterSend();
    }
}
