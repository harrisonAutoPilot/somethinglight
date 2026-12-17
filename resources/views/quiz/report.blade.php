<article class="report">
    <header class="report-hero">
        <div class="report-hero-top">
            <p class="report-kicker">Something Light · Abuja</p>
            <p class="report-date">{{ $date }}</p>
        </div>
        <div class="report-hero-body">
            <div>
                <p class="report-label">Your calorie target</p>
                <p class="report-number">{{ number_format($quiz->calorie_target) }}<span>kcal a day</span></p>
                <p class="report-goal">{{ $goal }} · {{ $goalNote }}</p>
            </div>
            <div class="report-day">
                <p class="report-kicker">Based on your calorie needs</p>
                <h2><a href="{{ route('quiz.menu', $quiz) }}">Browse the menu</a></h2>
                <p>{{ number_format($quiz->calorie_target) }} kcal, We have calculated your calories, and shared your daily calorie goal across breakfast, lunch and dinner..</p>
                <ul>
                    @foreach ($plates as $plate)
                        <li>
                            <span>{{ $plate['meal'] }}</span>
                            <strong>{{ number_format($plate['kcal']) }} <small>kcal</small></strong>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </header>

    <section class="report-stats">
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

    <section class="report-block">
        <h2>What you told us</h2>
        <dl class="report-facts">
            <div><dt>Asked for</dt><dd>{{ $asked }}</dd></div>
            <div><dt>Weight</dt><dd>{{ $weight }}</dd></div>
            <div><dt>Height</dt><dd>{{ $height }}</dd></div>
            <div><dt>Age</dt><dd>{{ $age }}</dd></div>
            <div><dt>Sex</dt><dd>{{ $sex }}</dd></div>
            <div><dt>Activity</dt><dd>{{ $activity }}</dd></div>
        </dl>
    </section>
</article>
