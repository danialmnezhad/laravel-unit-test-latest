<?php
namespace App\Services\File\FileManager;
use App\Services\Log\LogManager;

class PublicFileManager extends FileManager {
 public function __construct(LogManager $log_manager){
    parent::__construct('public', $log_manager);
 }    

}