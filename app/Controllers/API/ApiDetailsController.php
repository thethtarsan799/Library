<?php

namespace App\Controllers\Api;

use App\Services\CatalogService;
use App\Controllers\BaseController;

class ApiDetailsController extends BaseController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function show(): void
    {
        $id = filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );

        if (!$id) {
            $this->json([
                'success' => false,
                'message' => 'Invalid ID'
            ], 400);

            return;
        }

        $item = $this->catalogService->getById($id);

        if (empty($item)) {
            $this->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);

            return;
        }

        $this->json([
            'success' => true,
            'data' => $item
        ]);
    }
}