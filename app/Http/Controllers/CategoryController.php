<?php

namespace App\Http\Controllers;

use App\Http\Services\CategoryService;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiResponseTrait;

    private $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function pagination(Request $request)
    {
        $result = $this->categoryService->pagination($request);

        return $this->apiResponse(200, 'Categories Retrieved Successfully', $result);
    }
}
