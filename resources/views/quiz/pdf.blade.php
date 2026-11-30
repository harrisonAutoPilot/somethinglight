<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Something Light — {{ number_format($quiz->calorie_target) }} kcal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,380;9..144,500&family=Plus+Jakarta+Sans:wght@400;600&family=Shantell+Sans:wght@500&display=swap" rel="stylesheet">
    <style>
        @@page { size: A4; margin: 0; }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; background: #eee3d0; }
        body {
            padding: 18mm 16mm 16mm;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
        @include('quiz.report-css')
        .report-hero { flex-direction: row; padding: 12mm 11mm 10mm; }
        .report-number { font-size: 58px; }
        .report-stats { grid-template-columns: repeat(3, 1fr); }
        .report-split { grid-template-columns: 1.05fr .95fr; }
        .report-steps li { grid-template-columns: 8mm 1fr auto; break-inside: avoid; page-break-inside: avoid; }
        .report-facts div { grid-template-columns: 28mm 1fr; }
        .report-plan, .report-hero { break-inside: avoid; page-break-inside: avoid; }
        .report-foot {
            margin-top: 6mm; display: flex; justify-content: space-between;
            font-size: 10px; letter-spacing: .08em; text-transform: uppercase; color: #6f685d;
        }
    </style>
</head>
<body>
    @include('quiz.report')
    <p class="report-foot"><span>Something Light · Abuja</span><span>Same report as the result on screen</span></p>
</body>
</html>
