<?php
namespace App\Controllers\Api;

use App\Services\CatalogService;
use App\Controllers\BaseController;

class ApiCatalogController extends BaseController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function index(): void
    {
        $data = $this->catalogService->getCatalogPage($_GET);
        $this->json($data);//reusable method
    }

    public function home(): void
    {
        $data = $this->catalogService->getHomePageData();

        $this->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
?>