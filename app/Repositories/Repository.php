<?php
namespace App\Repositories;
use Illuminate\Database\Eloquent\Model;
abstract class Repository {
    protected Model $model;
    public function __construct(Model $model){
        $this->model = $model;
    }
    public function create(array $data) : ?Model{
        return $this->model->create($data);
    }
    public function find_by(array $criteria = []){
        $query = $this->model->query();
        foreach($criteria as $field=>$value){
          $query->where($field, $value);
        }
        return $query->first();
    }
    public function update(Model $model, array $data){
        return $model->update($data);
    }
    public function find_or_fail($id){
        return $this->model->findOrFail($id);
    }
}