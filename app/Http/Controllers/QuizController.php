<?php

namespace App\Http\Controllers;

use App\Models\BodyQuiz;
use App\Services\CalorieCalculator;
use App\Services\DocumentPrinter;
use App\Services\QuizReport;
use App\Support\Catalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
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
            'goals.*' => 'in:lose,maintain,gain,muscle',
            'weight_kg' => 'required|numeric|min:35|max:250',
            'height_ft' => 'required|integer|min:4|max:7',
            'height_in' => 'nullable|integer|min:0|max:11',
            'date_of_birth' => 'required|date|before:-16 years',
            'gender' => 'required|in:female,male',
            'activity_level' => 'required|in:'.implode(',', array_keys(Catalog::ACTIVITIES)),
            'intent' => 'nullable|in:view,pdf',
        ]);

        $estimate = $calculator->estimate($data);
        $quiz = BodyQuiz::query()->create([
            ...collect($data)->except(['goals', 'intent'])->all(),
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

    public function pdf(BodyQuiz $quiz, QuizReport $report, DocumentPrinter $printer): RedirectResponse|BinaryFileResponse
    {
        return $this->download($quiz, $report, $printer);
    }

    private function download(BodyQuiz $quiz, QuizReport $report, DocumentPrinter $printer): RedirectResponse|BinaryFileResponse
    {
        try {
            $path = $report->pdf($quiz, $printer);
        } catch (\Throwable $e) {
            Log::warning($e->getMessage());

            return redirect()->route('quiz.show', $quiz)->withErrors([
                'pdf' => 'The PDF could not be prepared. The result is still here.',
            ]);
        }

        return response()->download($path, 'Something-Light-'.$quiz->calorie_target.'-kcal.pdf')->deleteFileAfterSend();
    }
}
