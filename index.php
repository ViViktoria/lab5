<?php
$n = random_int(0, 100);
$numbers = [];

for ($i = 0; $i < $n; ++$i) {
    $numbers[] = random_int(-50, 50);
}

$reciprocalSum = 0.0;
$zeroIndexes = [];
$canCalculate = $n > 0;

foreach ($numbers as $index => $number) {
    if ($number == 0) {
        $zeroIndexes[] = $index + 1;
        $canCalculate = false;
    } else {
        $reciprocalSum += 1 / $number;
    }
}

$harmonicMean = null;
$calculationMessage = '';

if ($n === 0) {
    $calculationMessage = 'Неможливо обчислити середнє гармонійне: масив порожній.';
} elseif (!$canCalculate) {
    $calculationMessage = 'Неможливо обчислити середнє гармонійне: ряд містить нуль за позиційними номерами '
        . implode(', ', $zeroIndexes)
        . '. Ділення на нуль не допускається.';
} elseif ($reciprocalSum == 0.0) {
    $calculationMessage = 'Неможливо обчислити середнє гармонійне: сума обернених значень дорівнює нулю.';
} else {
    $harmonicMean = $n / $reciprocalSum;
}

function formatNumber(int $number): string
{
    return htmlspecialchars((string) $number, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторна робота №5 — масиви PHP</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #172033;
        }

        body {
            margin: 0;
            padding: 32px 16px;
        }

        main {
            max-width: 900px;
            margin: 0 auto;
        }

        h1 {
            margin-top: 0;
        }

        section {
            margin: 18px 0;
            padding: 20px;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 2px 12px rgb(23 32 51 / 8%);
        }

        .numbers {
            overflow-wrap: anywhere;
            line-height: 1.8;
        }

        .result {
            font-size: 1.25rem;
            font-weight: bold;
            color: #087a45;
        }

        .error {
            font-weight: bold;
            color: #a61b1b;
        }
    </style>
</head>
<body>
<main>
    <h1>Лабораторна робота №5. Робота з масивами даних у PHP</h1>

    <section>
        <h2>Варіант 3</h2>
        <p><strong>Кількість елементів n:</strong> <?= formatNumber($n) ?></p>
    </section>

    <section>
        <h2>Значення всіх елементів</h2>
        <?php if ($n === 0): ?>
            <p>Масив порожній.</p>
        <?php else: ?>
            <p class="numbers"><?= htmlspecialchars(implode(', ', $numbers), ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </section>

    <section>
        <h2>Незважене середнє гармонійне</h2>
        <?php if ($harmonicMean !== null): ?>
            <p class="result">
                <?= htmlspecialchars(number_format($harmonicMean, 6, ',', ' '), ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php else: ?>
            <p class="error"><?= htmlspecialchars($calculationMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
