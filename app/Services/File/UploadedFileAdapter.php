<?php
namespace App\Services\File;
use App\Contracts\File\FileAdapterContract;
use Illuminate\Http\UploadedFile;

class UploadedFileAdapter implements FileAdapterContract {
    public function __construct(public readonly UploadedFile $file){

    }
    public function get_file(){
      return $this->file;  
    }
}