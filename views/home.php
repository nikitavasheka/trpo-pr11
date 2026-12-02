<section class="hero"><div><p class="muted">Практическая работа №9</p><h1><?= e($shop['store_name']) ?></h1><p><?= e($shop['tagline']) ?></p><a class="button" href="/catalog">Перейти в каталог</a></div><img src="/assets/shop-logo.svg" alt="MVC Shop"></section>
<h2>Преимущества</h2>
<div class="grid"><?php foreach ($shop['benefits'] as $benefit): ?><article class="card"><?= e($benefit) ?></article><?php endforeach; ?></div>
