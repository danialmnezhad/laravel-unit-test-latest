<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 'image_path', 
        'description', 'author',
        'is_available',
    ];
    protected static function boot(){
        parent::boot();
        static::creating(function($model){
          foreach(['image_path', 'description'] as $field){
            if(is_null($model->$field)){
              $model->$field = '';  
            }
          }  
        });
    }
    public function getSearchableColumnsAttribute(){
      return ['title', 'description'];
    }
    public function scopeSearch($query, $term = ''){
      if($term){
       $term = "%{$term}%";
       $query->where(function($query) use($term){
        $searchable_columns = $this->searchable_columns; 
        foreach($searchable_columns as $field){
          $query->orWhere($field, "like", $term);
        }
       });
      }
      return $query;
    }
    public function scopeFilter_by_availability($query, $value = ''){
      if(is_numeric($value)){
       $value = intval($value);
       if(in_array($value, [0, 1])){
        $query->where('is_available', $value);
       }
      } 
      return $query;
    }

    public function scopeFilter_by_author($query, $author = ''){
      if($author){
       $query->where('author', 'like', "%{$author}%"); 
      }
      return $query;
    }
}
