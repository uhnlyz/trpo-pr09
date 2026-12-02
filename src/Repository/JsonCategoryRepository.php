<?php
declare(strict_types=1);
namespace App\Repositories;
use App\Models\Category;
final class JsonCategoryRepository {
    public function __construct(private string $file) {}
    public function all(): array { return array_map(static fn(array $r)=>new Category((int)$r['id'],(string)$r['name']),\jsonData($this->file)); }
}
