<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Something Light — {{ number_format($quiz->calorie_target) }} kcal</title>
    <style>
        @page { margin: 12mm 12mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #282827;
            background: #eee3d0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.35;
        }
        h2 { margin: 0 0 8px; color: #315331; font-family: DejaVu Serif, serif; font-size: 18px; font-weight: normal; }
        p { margin: 0; }
        .hero { background: #c05f3d; color: #eee3d0; border-radius: 16px; padding: 12px 14px 12px; }
        .hero-top, .stats, .facts, .meals, .steps { width: 100%; border-collapse: collapse; }
        .kicker { color: #efb641; font-size: 12px; }
        .date { text-align: right; color: #f3e2cf; font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase; }
        .label { margin-top: 10px; color: #f6efe4; }
        .number { margin: 2px 0; color: #eee3d0; font-family: DejaVu Serif, serif; font-size: 36px; line-height: 1; }
        .number span { display: block; margin-top: 4px; font-family: DejaVu Sans, sans-serif; font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase; }
        .goal { color: #f6efe4; }
        .hero-body { margin-top: 12px; }
        .day { border-top: 1px solid rgba(238, 227, 208, 0.35); padding-top: 10px; }
        .day h2 { color: #eee3d0; font-size: 16px; margin: 2px 0 4px; }
        .day p { color: #f6efe4; }
        .meals { margin-top: 8px; }
        .meals td { width: 33%; color: #eee3d0; vertical-align: top; }
        .meals strong { display: block; font-family: DejaVu Serif, serif; font-size: 16px; font-weight: normal; }
        .meals small { color: #f3e2cf; }
        .stats { margin-top: 12px; }
        .stats td { width: 50%; background: #f7f3ea; border: 1px solid #e2d3c0; padding: 10px 12px; vertical-align: top; }
        .stats p { color: #6d645c; font-size: 10px; letter-spacing: 0.1em; text-transform: uppercase; }
        .stats strong { display: block; margin: 4px 0 2px; color: #924e2a; font-family: DejaVu Serif, serif; font-size: 24px; font-weight: normal; }
        .stats span { color: #6f685d; }
        .block { margin-top: 12px; }
        .steps td { border-top: 1px solid #e4dccb; padding: 6px 0; vertical-align: top; }
        .steps .n { width: 28px; }
        .badge { width: 22px; height: 22px; border-radius: 11px; background: #4d7c4e; color: #fff; text-align: center; line-height: 22px; font-family: DejaVu Serif, serif; }
        .steps .value { text-align: right; font-weight: bold; white-space: nowrap; }
        .steps p { color: #3c3832; }
        .facts td { border-top: 1px solid #e4dccb; padding: 5px 0; }
        .facts .name { width: 110px; color: #6f685d; }
        .foot { margin-top: 12px; color: #6f685d; font-size: 9px; letter-spacing: 0.06em; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="hero">
        <table class="hero-top">
            <tr>
                <td class="kicker">Something Light · Abuja</td>
                <td class="date">{{ $date }}</td>
            </tr>
        </table>
        <p class="label">Your calorie target</p>
        <p class="number">{{ number_format($quiz->calorie_target) }}<span>kcal a day</span></p>
        <p class="goal">{{ $goal }} · {{ $goalNote }}</p>
        <div class="hero-body day">
            <p class="kicker">Based on your calorie needs</p>
            <h2>Browse the menu</h2>
            <p>{{ number_format($quiz->calorie_target) }} kcal, We have calculated your calories, and shared your daily calorie goal across breakfast, lunch and dinner..</p>
            <table class="meals">
                <tr>
                    @foreach ($plates as $plate)
                        <td>
                            {{ $plate['meal'] }}
                            <strong>{{ number_format($plate['kcal']) }} <small>kcal</small></strong>
                        </td>
                    @endforeach
                </tr>
            </table>
        </div>
    </div>

    <table class="stats">
        <tr>
            <td>
                <p>Daily burn</p>
                <strong>{{ number_format($quiz->tdee) }}</strong>
                <span>kcal, with activity</span>
            </td>
            <td>
                <p>Target</p>
                <strong>{{ number_format($quiz->calorie_target) }}</strong>
                <span>kcal, on {{ $goal }}</span>
            </td>
        </tr>
    </table>

    <div class="block">
        <h2>How this number was made</h2>
        <table class="steps">
            @foreach ($steps as $index => $step)
                <tr>
                    <td class="n"><div class="badge">{{ $index + 1 }}</div></td>
                    <td>
                        <strong>{{ $step[0] }}</strong>
                        <p>{{ $step[1] }}</p>
                    </td>
                    <td class="value">{{ $step[2] }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <div class="block">
        <h2>What you told us</h2>
        <table class="facts">
            <tr><td class="name">Asked for</td><td>{{ $asked }}</td></tr>
            <tr><td class="name">Weight</td><td>{{ $weight }}</td></tr>
            <tr><td class="name">Height</td><td>{{ $height }}</td></tr>
            <tr><td class="name">Age</td><td>{{ $age }}</td></tr>
            <tr><td class="name">Sex</td><td>{{ $sex }}</td></tr>
            <tr><td class="name">Activity</td><td>{{ $activity }}</td></tr>
        </table>
    </div>

    <p class="foot">Something Light · Abuja · Same report as the result on screen</p>
</body>
</html>
