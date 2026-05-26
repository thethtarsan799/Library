<?php

namespace App\Services;

use App\Interfaces\FormatRepositoryInterface;

class FormatService extends BaseService
{
    private FormatRepositoryInterface $repo;

    public function __construct(FormatRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function category_drop_down(): array
    {
        return $this->repo->get_category_drop_down();
    }

    public function format_array(?string $category = null): array
    {
        return $this->repo->get_format_drop_down($category);
    }

    public function genres_array(?string $category = null): array
    {
        return $this->repo->get_genres_drop_down($category);
    }
}
