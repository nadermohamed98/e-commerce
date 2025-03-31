<?php

namespace App\Http\Services;

use App\Http\Traits\ApiResponseTrait;
use App\Http\Repositories\CategoryRepository;
use App\Http\Traits\FileTrait;

class CategoryService
{
    use ApiResponseTrait,FileTrait;

    protected $CategoryRepository;

    public function __construct(CategoryRepository $CategoryRepository)
    {
        $this->CategoryRepository = $CategoryRepository;
    }

    public function pagination($request)
    {
        $conditions = $request->input('conditions', []);
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);
        $sort = $request->input('sort', 'id');
        $skip = $request->input('skip', '');
        $order = $request->input('order', 'asc');

        $result = $this->CategoryRepository->pagination($conditions, $limit, $page, $skip, $sort);
        $Categories = $result->toArray()['data'];
        $Categories = array_map(function($Category){
            return [
                'id' => $Category['id'],
                'name' => $Category['name'],
                'slug' => $Category['slug'],
                'image' => $this->getImageData($Category['image']),
                'count' => count($Category['products']),
            ];
        },$Categories);

        return $Categories;
    }
}
