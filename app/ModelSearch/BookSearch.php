<?php
namespace App\ModelSearch;
use App\Models\Book;

class BookSearch extends ModelSearch {
    public function __construct(Book $model){
        parent::__construct($model);
    }
    protected function definition() : array {
        return [
            's'=>'search',
            'author'=>'filter_by_author',
            'a'=>'filter_by_availability',
        ];
    }
}