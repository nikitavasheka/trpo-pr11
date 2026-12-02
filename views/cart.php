<h1>Корзина</h1>
<?php if ($flash): ?><p class="notice <?= $flash['error'] ? 'error' : '' ?>"><?= e($flash['message']) ?></p><?php endif; ?>
<?php if (!$lines): ?>
<p class="card">Корзина пуста. <a href="/catalog">Перейти в каталог</a></p>
<?php else: ?>
<div class="card table-wrap"><table><thead><tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th>Действие</th></tr></thead><tbody>
<?php foreach ($lines as $line): ?>
<tr><td><?= e($line['product']->name) ?></td><td><?= e($line['product']->formattedPrice()) ?> ₽</td><td><form method="post" action="/cart/update"><input type="hidden" name="product_id" value="<?= $line['product']->id ?>"><input aria-label="Количество" type="number" name="quantity" min="1" max="9999" value="<?= $line['quantity'] ?>" required><button>Обновить</button></form></td><td><?= number_format($line['subtotal'], 2, ',', ' ') ?> ₽</td><td><form method="post" action="/cart/remove"><input type="hidden" name="product_id" value="<?= $line['product']->id ?>"><button>Удалить</button></form></td></tr>
<?php endforeach; ?>
</tbody></table><h2>Итого: <?= number_format($total, 2, ',', ' ') ?> ₽</h2></div>
<p><a class="button" href="/checkout">Оформить заказ</a> <a href="/catalog">Продолжить покупки</a></p>
<?php endif; ?>
