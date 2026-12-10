<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <header>
        хедер сайта
    </header>

    <div class="container">
        <aside class="sidebar left">
            левый сайдбар
        </aside>

        <main>
            <?= $content ?>
        </main>

        <aside class="sidebar right">
            правый сайдбар
        </aside>
    </div>

    <footer>
        футер сайта
    </footer>
</body>
</html>
