<?php
declare(strict_types=1);
spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) return;
    $parts = explode('\\', substr($class, 4));
    $map = ['Controllers'=>'Controller','Models'=>'Model','Repositories'=>'Repository','Services'=>'Service'];
    $parts[0] = $map[$parts[0]] ?? $parts[0];
    $file = __DIR__ . '/' . implode('/', $parts) . '.php';
    if (is_file($file)) require $file;
});
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function input(array $source, string $key): string {
    return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : '';
}
function number(array $source, string $key): int {
    $value = filter_var($source[$key] ?? null, FILTER_VALIDATE_INT);
    return $value === false ? 0 : (int)$value;
}
function jsonData(string $file): array {
    $raw = file_get_contents($file);
    if ($raw === false) throw new RuntimeException('Не удалось прочитать данные');
    $data = json_decode($raw,true,512,JSON_THROW_ON_ERROR);
    if (!is_array($data)) throw new RuntimeException('Ожидался массив');
    return $data;
}
function render(string $view, array $data = [], int $status = 200): array { return ['view'=>$view,'data'=>$data,'status'=>$status]; }
function redirect(string $path): never { header('Location: '.$path); exit; }
