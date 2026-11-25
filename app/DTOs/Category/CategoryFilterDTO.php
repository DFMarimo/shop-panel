<?php

namespace App\DTOs\Category;

final class CategoryFilterDTO
{
    public function __construct(
        public readonly ?string $search = null,
        public readonly ?int    $level = null,
        public readonly ?bool   $isActive = null,
        public readonly bool    $withTrashed = false,
        public readonly bool    $onlyTrashed = false,
        public readonly int     $perPage = 20,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            search: isset($data['search']) && $data['search'] !== ''
                ? trim((string)$data['search'])
                : null,
            level: isset($data['level']) && $data['level'] !== ''
                ? (int)$data['level']
                : null,
            isActive: array_key_exists('is_active', $data) && $data['is_active'] !== null && $data['is_active'] !== ''
                ? filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN)
                : null,
            withTrashed: (bool)($data['with_trashed'] ?? false),
            onlyTrashed: (bool)($data['only_trashed'] ?? false),
            perPage: (int)($data['per_page'] ?? 20),
        );
    }
}
