<?php

namespace App\Http\Services;

use App\Http\Repositories\ProductRepository;
use App\Http\Traits\FileTrait;
use App\Models\Favorite;
use Carbon\Carbon;

class ProductService
{
    use FileTrait;
    protected $ProductRepository;

    public function __construct(ProductRepository $ProductRepository)
    {
        $this->ProductRepository = $ProductRepository;
    }

    public function pagination($request)
    {
        $conditions = $request->input('conditions', []);
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);
        $sort = $request->input('sort', 'id');
        $skip = $request->input('skip', '');
        $order = $request->input('order', 'asc');

        $result = $this->ProductRepository->pagination($conditions, $limit, $page, $skip, $sort);
        $products = $result->toArray()['data'];
        $products = array_map(function($product){
            return [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'sale_price' => $product['sale_price'],
                'description' => $product['description'],
                'image' => $this->getImageData($product['image']),
                'review_count' => count($product['reviews']),
                'is_favorite' => $this->checkIfFavorite($product['id'],1),
                'total_sales' => $product['total_sales'],
                'created_at' => Carbon::parse($product['created_at'])->format('Y-m-d'),
                'category' => [
                    'id' => $product['category']['id'],
                    'name' => $product['category']['name'],
                ]
            ];
        },$products);

        return $products;
    }

    public function addToFav($id,$user_id){
        return $this->ProductRepository->addToFav($id,$user_id);
    }

    public function removeToFav($id,$user_id){
        return $this->ProductRepository->removeToFav($id,$user_id);
    }

    protected function checkIfFavorite($product_id,$user_id){
        return Favorite::where('product_id',$product_id)->where('user_id',$user_id)->exists();
    }
}
