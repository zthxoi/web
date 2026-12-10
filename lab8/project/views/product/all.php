<h1>Список всех продуктов</h1>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Категория</th>
            <th>Стоимость</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $id => $product): ?>
            <tr>
                <td><?= (int) $id ?></td>
                <td><?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= (int) $product['price'] ?>$</td>
                <td><?= (int) $product['quantity'] ?></td>
                <td><?= htmlspecialchars((string) $product['category'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= (int) ($product['price'] * $product['quantity']) ?>$</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
