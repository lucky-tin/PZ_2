<?php
/**
 * Практична робота №2 - Виправлена версія з налагодженням
 */

// 1. Preparing
$apiKey = '';
$cx = '';

$items = [];
$searchQuery = '';
$debugError = null; // Для відстеження помилок API

// 2. Handling
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchQuery = trim($_GET['search']);

    $url = "https://www.googleapis.com/customsearch/v1?key=" . $apiKey . "&cx=" . $cx . "&q=" . urlencode($searchQuery);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false, // ВАЖЛИВО: ігноруємо помилки сертифікатів на локалці
        CURLOPT_TIMEOUT => 10
    ]);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        $debugError = "Помилка підключення (CURL): " . $curlError;
    } else {
        $results = json_decode($response, true);

        // Перевіряємо, чи повернув Google помилку в JSON
        if (isset($results['error'])) {
            $debugError = "Помилка Google API: " . $results['error']['message'];
        } elseif (isset($results['items'])) {
            $items = $results['items'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>My Browser - Debug Mode</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; background: #fafafa; }
        .search-box { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        input[type="text"] { width: 70%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; }
        input[type="submit"] { padding: 12px 25px; background: #4285f4; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .error-msg { background: #ffebee; color: #c62828; padding: 15px; border-radius: 6px; margin: 20px 0; border: 1px solid #ef9a9a; }
        .result-item { background: white; padding: 20px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #eee; }
        .result-item a { color: #1a0dab; text-decoration: none; font-size: 18px; font-weight: bold; }
        .result-link { color: #006621; font-size: 13px; display: block; margin-bottom: 5px; }
        .snippet { color: #444; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>

<div class="search-box">
    <h1>My Browser</h1>
    <form method="GET">
        <input type="text" name="search" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Що шукаємо?">
        <input type="submit" value="Submit">
    </form>

    <?php if ($debugError): ?>
        <div class="error-msg">
            <strong>Увага!</strong> <?= htmlspecialchars($debugError) ?>
        </div>
    <?php endif; ?>
</div>

<div style="margin-top: 30px;">
    <?php if (!empty($items)): ?>
        <h3>Результати для: <?= htmlspecialchars($searchQuery) ?></h3>
        <?php foreach ($items as $item): ?>
            <div class="result-item">
                <span class="result-link"><?= htmlspecialchars($item['displayLink']) ?></span>
                <a href="<?= htmlspecialchars($item['link']) ?>" target="_blank"><?= htmlspecialchars($item['title']) ?></a>
                <div class="snippet"><?= htmlspecialchars($item['snippet']) ?></div>
            </div>
        <?php endforeach; ?>
    <?php elseif ($searchQuery !== '' && !$debugError): ?>
        <p>За запитом "<strong><?= htmlspecialchars($searchQuery) ?></strong>" результатів не знайдено. Перевірте налаштування "Search the entire web" у панелі Google.</p>
    <?php endif; ?>
</div>

</body>
</html>