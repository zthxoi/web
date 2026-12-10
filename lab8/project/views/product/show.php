<h1>Продукт "<?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8') ?>" из категории "<?= htmlspecialchars((string) $product['category'], ENT_QUOTES, 'UTF-8') ?>"</h1>

<p>
    Цена: <?= (int) $product['price'] ?>$, количество: <?= (int) $product['quantity'] ?>
</p>

<p>
    Стоимость (цена * количество): <?= (int) $total ?>$
</p>
