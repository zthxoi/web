<h1>Товар: <?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8') ?></h1>

<p>
    <strong>Описание:</strong>
    <?= nl2br(htmlspecialchars((string) $product['description'], ENT_QUOTES, 'UTF-8')) ?>
</p>

<p>
    <strong>Цена:</strong>
    <?= number_format((float) $product['price'], 2, '.', '') ?>$
</p>

<p>
    <strong>Количество:</strong>
    <?= (int) $product['quantity'] ?>
</p>

<p>
    <strong>Стоимость (цена × количество):</strong>
    <?= number_format((float) $total, 2, '.', '') ?>$
</p>

<p><a href="/lab8/products/all/">Вернуться ко всем товарам</a></p>
