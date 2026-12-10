<h1><?= htmlspecialchars((string) $h1, ENT_QUOTES, 'UTF-8') ?></h1>

<div id="content">
    <?php if (empty($pages)): ?>
        <p>В таблице pages пока нет записей.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>id</th>
                    <th>title</th>
                    <th>ссылка</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pages as $page): ?>
                    <tr>
                        <td><?= (int) $page['id'] ?></td>
                        <td><?= htmlspecialchars((string) $page['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="/lab8/page/<?= (int) $page['id'] ?>/">Открыть страницу</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
