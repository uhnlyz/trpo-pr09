<section class="hero"><div class="eyebrow">УЧЕБНЫЙ МАГАЗИН</div><h1><?= e($store_name) ?></h1><p><?= e($tagline) ?></p><a class="button" href="/catalog">Перейти в каталог</a></section>
<section class="panel"><h2>Преимущества</h2><div class="benefits"><?php foreach($benefits as $benefit): ?><article class="benefit"><?= e($benefit) ?></article><?php endforeach; ?></div></section>
