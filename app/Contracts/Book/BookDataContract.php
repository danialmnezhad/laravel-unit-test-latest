<?php
namespace App\Contracts\Book;
use App\Contracts\File\FileAdapterContract;

interface BookDataContract {
    public function get_title() : string;
    public function get_description() : string;
    public function get_author() : string;
    public function get_image_file() : ?FileAdapterContract;
}