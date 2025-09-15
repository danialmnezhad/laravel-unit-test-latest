<?php
namespace App\Services\Book;
use App\Contracts\Book\BookDataContract;
use App\Http\Requests\BookRequest;
use App\Contracts\File\FileAdapterContract;
use App\Services\File\UploadedFileAdapter;

class HttpRequestBookData implements BookDataContract {
    public function __construct(public readonly BookRequest $req){}

    public function get_title() : string {
        return $this->req->input('title');
    }

    public function get_author() : string {
        return (string) $this->req->input('author');
    }

    public function get_description() : string {
        return (string)$this->req->input('description');
    }
    public function get_image_file() : ?FileAdapterContract{
        $file = $this->req->file('image');
        return !is_null($file) ? new UploadedFileAdapter($file) : null;
    }
    
}