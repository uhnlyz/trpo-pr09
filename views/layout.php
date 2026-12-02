<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title??'Учебный магазин') ?></title><link rel="stylesheet" href="/assets/styles.css"></head>
<body><header class="topbar"><a class="brand" href="/"><img src="/assets/shop-logo.svg" alt="" width="34"> Учебный магазин</a><nav><a href="/">Главная</a><a href="/catalog">Каталог</a><a href="/about">О магазине</a><a href="/cart">Корзина (<?= $cartCount ?>)</a></nav></header>
<main class="container"><?= $content ?></main><footer class="footer">Учебный интернет-магазин · Практическая работа № 9</footer></body></html>
