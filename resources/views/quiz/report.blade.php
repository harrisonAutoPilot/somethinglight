<article class="report">
    <header class="report-hero">
        <div>
            <p class="report-kicker">Something Light · Abuja</p>
            <p class="report-label">Your calorie target</p>
            <p class="report-number">{{ number_format($quiz->calorie_target) }}<span>kcal a day</span></p>
            <p class="report-goal">{{ $goal }} · {{ $goalNote }}</p>
        </div>
        <p class="report-date">{{ $date }}</p>
    </header>

    <section class="report-stats">
        <div>
            <p>Resting burn</p>
            <strong>{{ number_format($quiz->bmr) }}</strong>
            <span>kcal, before activity</span>
        </div>
        <div>
            <p>Daily burn</p>
            <strong>{{ number_format($quiz->tdee) }}</strong>
            <span>kcal, with activity</span>
        </div>
        <div>
            <p>Target</p>
            <strong>{{ number_format($quiz->calorie_target) }}</strong>
            <span>kcal, on {{ $goal }}</span>
        </div>
    </section>

    <section class="report-block">
        <h2>How this number was made</h2>
        <ol class="report-steps">
            @foreach ($steps as $index => $step)
                <li>
                    <span>{{ $index + 1 }}</span>
                    <div>
                        <strong>{{ $step[0] }}</strong>
                        <p>{{ $step[1] }}</p>
                    </div>
                    <em>{{ $step[2] }}</em>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="report-split">
        <div class="report-block">
            <h2>What you told us</h2>
            <dl class="report-facts">
                <div><dt>Asked for</dt><dd>{{ $asked }}</dd></div>
                <div><dt>Weight</dt><dd>{{ $weight }}</dd></div>
                <div><dt>Height</dt><dd>{{ $height }}</dd></div>
                <div><dt>Age</dt><dd>{{ $age }}</dd></div>
                <div><dt>Sex</dt><dd>{{ $sex }}</dd></div>
                <div><dt>Activity</dt><dd>{{ $activity }}</dd></div>
            </dl>
        </div>
        <div class="report-plan">
            <p class="report-kicker">The plan that fits</p>
            @if ($quiz->plan)
                <h2>{{ $quiz->plan->name }}</h2>
                <p>{{ $quiz->plan->description }}</p>
                @if ($range)
                    <p class="report-range">On {{ $goal }}, this plan is aimed at {{ number_format($range['min']) }}–{{ number_format($range['max']) }} kcal.</p>
                @endif
                <p>{{ $portion }}</p>
                <ul>
                    @foreach ($plans as $plan)
                        <li>
                            <span>{{ $plan->scopeLabel() }}</span>
                            <strong>@naira($plan->priceFor($quiz->recommended_goal, 'week')) <small>a week</small></strong>
                        </li>
                    @endforeach
                </ul>
            @else
                <h2>Start from the menu</h2>
                <p>No weekday plan sits on this number. The {{ $goal }} tier on the menu is still the right place to begin.</p>
                <p>{{ $portion }}</p>
            @endif
        </div>
    </section>
</article>
