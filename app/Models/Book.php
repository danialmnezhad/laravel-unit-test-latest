<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title', 'image_path', 
        'description', 'author'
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
    
}
