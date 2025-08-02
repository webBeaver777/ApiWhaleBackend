<?php

namespace App\Support\Searchable;

class SearchManager
{
    private $model;

    private string $term;

    private $searchResult;

    public function term(string $term)
    {
        $this->term = $term;

        return $this;
    }

    public function model($model)
    {
        $this->model = $model;

        return $this;
    }

    public function execute()
    {
        $this->searchResult = $this->model->where(function ($query) {
            $query->where('name', 'LIKE', $this->term.'%')
                ->orWhere('account', 'LIKE', $this->term)
                ->orWhere('nickname', 'LIKE', $this->term.'%');
        });

        return $this;
    }

    public function items()
    {
        return $this->searchResult->paginate(10);
    }

    public function total()
    {
        return $this->searchResult->count();
    }
}
