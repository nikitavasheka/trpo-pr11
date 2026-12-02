<h1>Оформление заказа</h1>
<?php if (isset($errors['form'])): ?><p class="notice error"><?= e($errors['form']) ?></p><?php endif; ?>
<?php if (!$lines): ?>
<p class="card">Корзина пуста. <a href="/catalog">Перейти в каталог</a></p>
<?php else: ?>
<div class="card"><p>Стоимость товаров: <strong><?= number_format($total,2,',',' ') ?> ₽</strong></p>
<form class="checkout" method="post" action="/checkout" novalidate>
<input type="hidden" name="token" value="<?= e($token) ?>">
<?php foreach (['name'=>'Имя','email'=>'Email','address'=>'Адрес (для курьера)','comment'=>'Комментарий (необязательно)'] as $field=>$label): ?>
<label><?= e($label) ?><input name="<?= e($field) ?>" type="<?= $field === 'email' ? 'email' : 'text' ?>" value="<?= e($old[$field]) ?>"></label>
<?php if (isset($errors[$field])): ?><span class="field-error"><?= e($errors[$field]) ?></span><?php endif; ?>
<?php endforeach; ?>
<label>Способ доставки<select name="delivery"><option value="">Выберите способ</option>
<?php foreach ($methods as $method): ?><option value="<?= e($method['id']) ?>" <?= $old['delivery'] === $method['id'] ? 'selected' : '' ?>><?= e($method['title']) ?> — <?= number_format($method['price'],0,',',' ') ?> ₽</option><?php endforeach; ?>
</select></label>
<?php if (isset($errors['delivery'])): ?><span class="field-error"><?= e($errors['delivery']) ?></span><?php endif; ?>
<button>Подтвердить заказ</button> <a href="/cart">Вернуться в корзину</a>
</form></div>
<?php endif; ?>
