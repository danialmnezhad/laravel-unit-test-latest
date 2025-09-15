<?php
namespace App\Services\Log;
use Illuminate\Support\Facades\Log as BaseLog;
class LogManager {
   public function log_exception(\Exception $ex){
    $error = $ex->getMessage().'in file: '.$ex->getFile().' and in line: '.$ex->getLine();
    BaseLog::critical($error); 
   } 
}