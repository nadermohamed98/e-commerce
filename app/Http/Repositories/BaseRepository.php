<?php

namespace App\Http\Repositories;

class BaseRepository
{
    protected $Model;
    protected $TranslationModel;
    protected $SearchableFieldsAsLike;
    protected $SearchableFieldsAsWhereHasAndSpecial;

    public function __construct($Model, $TranslationModel = null)
    {
        $this->Model = $Model;
        $this->TranslationModel = $TranslationModel;
    }

    public function handleConditions(array $conditions, $default_conditions): array
    {
        $processedConditions = array_merge($default_conditions, $conditions);
        return $processedConditions;
    }

    public function getAllWithCond($conditions = [], $with = [], $limit = 10, $page = 1, $skip = 0, $sort = null, $searchableFieldsAsLike = [], $searchableFieldsAsWhereHasAndSpecial = []): mixed
    {
        $this->SearchableFieldsAsLike = $searchableFieldsAsLike;
        $this->SearchableFieldsAsWhereHasAndSpecial = $searchableFieldsAsWhereHasAndSpecial;
        $query = $this->Model->query();

        foreach ($conditions as $key => $value) {
            switch ($key) {
                case 'or':
                    $this->applyOrWhere($query, $value);
                    break;
                case 'in':
                    $this->applyWhereIn($query, $value);
                    break;
                case 'relation':
                    $this->applyWhereHas($query, $value);
                    break;
                case 'exclude':
                    $this->applyWhereNotIn($query, $value);
                    break;
                default:
                    $this->applyDefaultCondition($query, $key, $value);
                    break;
            }
        }

        $withRelations = $this->TranslationModel ? array_merge(['translations'], $with) : $with;

        if ($sort) {
            $this->applySorting($query, $sort);
        }

        if ($skip > 0) {
            $query->skip($skip);
        }

        return $query->with($withRelations)->paginate($limit, ['*'], 'page', $page);
    }

    public function findById($id, $with = [])
    {
        return $this->Model::where('id', $id)->with($with)->first();
    }

    public function findBySlug($slug, $with = [])
    {
        return $this->Model::where('slug', $slug)->with($with)->first();
    }

    public function findAllBySlugs($slugs, $with = [])
    {
        return $this->Model::whereIn('slug', $slugs)->with($with)->get();
    }

    // Applying ORM Operations -----------------------------------
    private function applyWhereHas($query, $value)
    {
        if (is_array($value)) {
            foreach ($value as $relation => $conditionValue) {
                $field = $this->SearchableFieldsAsWhereHasAndSpecial[$relation] ?? 'id';
                $query->whereHas($relation, function ($q) use ($conditionValue, $field) {
                    if (is_array($conditionValue)) {
                        $q->whereIn($field, $conditionValue);
                    } else {
                        $q->where($field, $conditionValue);
                    }
                });
            }
        }
    }
    private function applyOrWhere($query, $value)
    {
        if (is_array($value)) {
            $query->orWhere($value[0], $value[1]);
        }
    }
    private function applyWhereIn($query, $value)
    {
        if (is_array($value)) {
            if (isset($value['id'])) {
                $query->whereIn('id', $value['id']);
            }
            else if (isset($value[0]) && isset($value[1]) && is_array($value[1])) {
                $query->whereIn($value[0], $value[1]);
            }else{
                foreach($value as $key => $data){
                    $query->whereIn($key,$data);
                }
            }
        }
    }
    private function applyDefaultCondition($query, $key, $value)
    {
        if (in_array($key, $this->SearchableFieldsAsLike)) {
            $query->where($key, 'LIKE', '%' . $value . '%');
        } elseif (is_array($value)) {
            $query->where($key, $value[0], $value[1]);
        } else {
            $query->where($key, $value);
        }
    }
    private function applySorting($query, $sort)
    {
        switch ($sort) {
            case 'date':
                $query->orderBy('created_at', 'ASC');
                break;

            case 'best_selling':
                $query->orderBy('total_sales', 'DESC');
                break;

            case 'new_arrivals':
                $query->orderBy('created_at', 'DESC');
                break;

            case 'price_asc':
                $query->orderBy('price', 'ASC');
                break;

            case 'price_desc':
                $query->orderBy('price', 'DESC');
                break;

            case 'is_default':
                $query->orderBy('is_default', 'DESC');
                break;
        }
    }
    private function applyWhereNotIn($query, $value)
    {
        // Ensure $value is an associative array with key as column name and value as an array
        if (is_array($value)) {
            foreach ($value as $column => $excludedValues) {
                if (is_string($column) && is_array($excludedValues)) {
                    $query->whereNotIn($column, $excludedValues);
                }
            }
        }

        return $query;
    }


    // Simple CRUD Operations --------------------------------------
    public function create(array $data)
    {
        return $this->Model->create($data);
    }

    public function update($id, array $data)
    {
        $record = $this->Model->findOrFail($id);
        $record->update($data);
        return $record;
    }

    public function delete($id)
    {
        $record = $this->Model->findOrFail($id);
        $record->delete();
        return $record;
    }
}