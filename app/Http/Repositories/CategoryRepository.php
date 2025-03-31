<?php

namespace App\Http\Repositories;

use App\Http\Repositories\BaseRepository;
use App\Models\{Category};

class CategoryRepository extends BaseRepository
{
    protected const DEFAULT_CONDITIONS = [];
    protected const DEFAULT_RELATIONS = ['products'];
    protected const SearchableFieldsAsLike = [];
    protected const SearchableFieldsAsWhereHasAndSpecial = [];

    public function __construct(Category $Category)
    {
        parent::__construct($Category);
    }
    
    public function pagination($conditions, $limit, $page, $skip, $sort)
    {
        $conditions = $this->handleConditions($conditions,self::DEFAULT_CONDITIONS);

        return $this->getAllWithCond($conditions, self::DEFAULT_RELATIONS, $limit, $page, $skip, $sort);
    }
}
