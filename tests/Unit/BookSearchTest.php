<?php
namespace Tests\Unit;
use Mockery;
use Tests\TestCase;
use App\Models\Book;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\ModelSearch\BookSearch;

class BookSearchTest extends TestCase
{
    protected function tearDown() : void {
        parent::tearDown();
        Mockery::close();
    }
    public function test_example(): void
    {
       $model = Mockery::mock(Book::class);
       $query = Mockery::mock(Builder::class);
       $model->shouldReceive('newQuery')->once()->andReturn($query); 
       $bs = new BookSearch($model); 
       $filters = [];
       foreach($bs->get_definition() as $filter=>$query_method){
        $value = "somevalue".rand(1,12);
        $query->shouldReceive($query_method)->once()->with($value)->andReturn($query);
        $filters[$filter] = $value;
       }
       $result = $bs->search($filters);
       $this->assertInstanceOf(Builder::class, $result);
    }
}
