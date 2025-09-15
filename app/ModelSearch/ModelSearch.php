<?php
namespace App\ModelSearch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

abstract class ModelSearch {
  protected Model $model;
  protected $per_page = 20;
  public function __construct(Model $model){
    $this->model = $model;
  }  

  protected abstract function definition() : array;
  public function search(array $filters = []) : Builder{
   $query = $this->model->newQuery();
   foreach($this->definition() as $filter=>$filter_method){
    if(in_array($filter, array_keys($filters))){
      call_user_func_array([$query, $filter_method], [$filters[$filter]]);  
    }
   } 
   return $query;
  }
  public function paginate(array $filters = []){
   return $this->search($filters)->paginate($this->per_page); 
  }
  public function get_definition() : array{
    return $this->definition();
  }
}