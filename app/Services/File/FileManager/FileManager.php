<?php
namespace App\Services\File\FileManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\FilesystemAdapter;
use App\Services\Log\LogManager;
use App\Contracts\File\FileAdapterContract;

abstract class FileManager {
    protected FilesystemAdapter $file_system;
    protected LogManager $log_manager;

    public function __construct(string $file_system,
      LogManager $log_manager){
      $this->file_system = Storage::disk($file_system);
      $this->log_manager = $log_manager;  
    }
    public function save_file(FileAdapterContract $file, string $path) : string{
      try{
        $out = $this->file_system->putFile($path, $file->get_file());
        return $out ? $out : '';
      }catch(\Exception $ex){
       $this->log_manager->log_exception($ex); 
       return ''; 
      } 
    }
    public function delete_file(string $path) : bool{
      try{  
       $result = $this->file_system->delete($path);
       return $result ? true : false; 
      }catch(\Exception $ex){
       $this->log_manager->log_exception($ex);
       return false; 
      }
    }
}