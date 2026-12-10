<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/lab8/project/webroot/styles.css">
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <div class="site-header__inner">
                <span class="site-brand">Учебный MVC-сайт</span>
                <span class="site-header__label">Хедер сайта</span>
            </div>
        </header>

        <div class="container">
            <aside class="sidebar sidebar--left">
                <h2>Левый сайдбар</h2>
                <p>Дополнительная информация сайта.</p>
            </aside>

            <main class="main-content">
                <?= $content ?>
            </main>

            <aside class="sidebar sidebar--right">
                <h2>Правый сайдбар</h2>
                <p>Блок дополнительных материалов.</p>
            </aside>
        </div>

        <footer class="site-footer">Футер сайта · Лабораторная работа №8</footer>
    </div>
</body>
</html>
