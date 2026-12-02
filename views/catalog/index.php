<h1>Каталог товаров</h1>
<form class="card filters" method="get" action="/catalog">
<label>Категория <select name="category"><option value="">Все категории</option>
<?php foreach ($categories as $c): ?><option value="<?= $c->id ?>" <?= $category === (string)$c->id ? 'selected' : '' ?>><?= e($c->name) ?></option><?php endforeach; ?>
<?php if ($category !== '' && !isset($categories[$category])): ?><option selected value="<?= e($category) ?>">Неизвестная категория</option><?php endif; ?>
</select></label>
<label>Сортировка <select name="sort">
<?php foreach (['name'=>'По названию','price'=>'Сначала дешевле','price_desc'=>'Сначала дороже'] as $key=>$label): ?><option value="<?= e($key) ?>" <?= $sort === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
</select></label><button>Показать</button><a href="/catalog">Сбросить</a>
</form>
<p>Найдено товаров: <span id="count"><?= count($items) ?></span></p>
<?php if (!$items): ?><p class="card">Товары не найдены.</p><?php endif; ?>
<div class="grid"><?php foreach ($items as $item): ?><article class="card" data-id="<?= $item->id ?>"><p class="muted"><?= e($categories[$item->categoryId]->name ?? 'Без категории') ?></p><h2><?= e($item->name) ?></h2><strong><?= e($item->formattedPrice()) ?> ₽</strong><p><?= $item->stock === null ? 'Остаток не указан' : ($item->stock ? 'В наличии: ' . $item->stock : 'Нет в наличии') ?></p><a href="/product/<?= $item->id ?>">Подробнее</a><form method="post" action="/cart/add"><input type="hidden" name="product_id" value="<?= $item->id ?>"><button>В корзину</button></form></article><?php endforeach; ?></div>
