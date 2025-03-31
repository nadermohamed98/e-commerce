<?php

namespace App\Http\Repositories;

use App\Http\Repositories\BaseRepository;
use App\Models\{Favorite, Product};

class ProductRepository extends BaseRepository
{
    protected const DEFAULT_CONDITIONS = [];
    protected const DEFAULT_RELATIONS = ['category','reviews'];
    protected const SearchableFieldsAsLike = [];
    protected const SearchableFieldsAsWhereHasAndSpecial = [];

    public function __construct(Product $product)
    {
        parent::__construct($product);
    }
    
    public function pagination($conditions, $limit, $page, $skip, $sort)
    {
        $conditions = $this->handleConditions($conditions,self::DEFAULT_CONDITIONS);

        return $this->getAllWithCond($conditions, self::DEFAULT_RELATIONS, $limit, $page, $skip, $sort);
    }

    public function addToFav($id,$user_id){
        return Favorite::create([
            'product_id' => $id,
            'user_id' => $user_id,
        ]);
    }

    public function removeToFav($id,$user_id){
        return Favorite::where('product_id', $id)->where('user_id', $user_id)->delete();
    }
}
