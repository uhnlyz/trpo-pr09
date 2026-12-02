<?php
declare(strict_types=1);
namespace App\Controllers;
final class ErrorController { public function notFound(): array { return \render('not-found',['title'=>'Страница не найдена'],404); } }
