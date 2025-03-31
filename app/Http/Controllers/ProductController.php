<?php

namespace App\Http\Controllers;

use App\Http\Services\ProductService;
use App\Http\Traits\ApiResponseTrait;
use App\Http\Traits\FileTrait;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponseTrait;

    private $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function pagination(Request $request)
    {
        $result = $this->productService->pagination($request);

        return $this->apiResponse(200, 'Products Retrieved Successfully', $result);
    }

    public function addToFav(int $id){
        $user_id = auth()->user()->id ?? 1;
        $result = $this->productService->addToFav($id,$user_id);
        return $this->apiResponse(200, 'Product Added to Favorites', $result);
    }

    public function removeToFav(int $id){
        $user_id = auth()->user()->id ?? 1;
        $result = $this->productService->removeToFav($id,$user_id);
        return $this->apiResponse(200, 'Product Removed From Favorites', $result);
    }
}
