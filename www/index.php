<?php
declare(strict_types=1);

function escape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function duration(int $minutes): string {
    return sprintf('%d ч %02d мин', intdiv($minutes, 60), $minutes % 60);
}

try {
    $mysql = new PDO('mysql:host=db;dbname=workshop;charset=utf8mb4', 'student', getenv('MYSQL_PASSWORD'));
    $pg = new PDO('pgsql:host=postgresql;dbname=prints', 'student', getenv('POSTGRES_PASSWORD'));
    $models = $mysql->query('SELECT id, name FROM models')->fetchAll(PDO::FETCH_KEY_PAIR);
    $jobs = $pg->query('SELECT id, model_id, material, grams, minutes FROM jobs ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Не удалось загрузить журнал. Проверьте подключение к базам данных.');
}
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Мастерская · Журнал 3D-печати</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<header><svg width="32" height="36" viewBox="0 0 32 36" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M2 10 16 3 30 10 16 17Z M2 18 16 25 30 18 M2 26 16 33 30 26"/></svg>МАСТЕРСКАЯ</header>
<h1>Журнал 3D-печати</h1>
<dl>
<div><dt>Заданий</dt><dd><?= count($jobs) ?></dd></div>
<div><dt>Расход пластика</dt><dd><?= array_sum(array_column($jobs,'grams')) ?> г</dd></div>
<div><dt>Время печати</dt><dd><?= duration(array_sum(array_column($jobs,'minutes'))) ?></dd></div>
</dl>
<section>
<table>
<thead><tr><th>№</th><th>Модель</th><th>Материал</th><th>Расход</th><th>Время</th></tr></thead>
<tbody>
<?php foreach ($jobs as $job): ?>
<tr>
<td><?= (int)$job['id'] ?></td>
<td><?= escape($models[$job['model_id']] ?? 'Нет в каталоге') ?></td>
<td><span><?= escape($job['material']) ?></span></td>
<td><?= (int)$job['grams'] ?> г</td>
<td><?= duration((int)$job['minutes']) ?></td>
</tr>
<?php endforeach ?>
</tbody>
</table>
</section>
<footer>Каталог моделей · MySQL &nbsp; / &nbsp; Задания · PostgreSQL</footer>
</main>
</body>
</html>
