<?php

namespace App\DTOs\Category;

final class CategoryDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?int   $parentId = null,
        public readonly bool   $isActive = true,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: trim((string)$data['name']),
            parentId: isset($data['parent_id']) ? (int)$data['parent_id'] : null,
            isActive: (bool)($data['is_active'] ?? true),
        );
    }
}
