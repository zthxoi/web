<h1>Список всех товаров</h1>

<?php if (empty($products)): ?>
    <p>В таблице products пока нет товаров.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Цена</th>
                <th>Количество</th>
                <th>Описание</th>
                <th>Стоимость</th>
                <th>Ссылка</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= (int) $product['id'] ?></td>
                    <td><?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float) $product['price'], 2, '.', '') ?>$</td>
                    <td><?= (int) $product['quantity'] ?></td>
                    <td><?= htmlspecialchars((string) $product['description'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float) $product['price'] * (int) $product['quantity'], 2, '.', '') ?>$</td>
                    <td><a href="/lab8/product/<?= (int) $product['id'] ?>/">Открыть товар</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
