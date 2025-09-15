<?php

namespace Tests\Unit;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected $init_user;
    protected $user_repo;

    protected function setUp() : void {
        parent::setUp();
        $this->user_repo = app(UserRepository::class);
        $this->init_user = $this->user_repo->create([
            'name'=>'danial', 'email'=>'dani@example.com', 
            'password'=>'danial',
        ]);
    }
    public static function get_creation_test_data(){
        $data = [
            'name'=>'dani', 'email'=>'dani@gmail.com',
            'password'=>'somepassword',
        ];
        return [
            'successful creation'=>[
                'data'=>$data,
                'should_fail'=>false,
            ],
            'failed creation'=>[
                'data'=>[...$data, 'email'=>'dani@example.com'],
                'should_fail'=>true,
            ]
        ];
    }
    #[DataProvider('get_creation_test_data')]
    public function test_user_creation($data = [], $should_fail = false,): void
    {
        if($should_fail){
         /* it may be query exception or db server might have been shut down */   
         $this->expectException(\Exception::class);   
        }
        $res = $this->user_repo->create($data);
        if(!$should_fail){
            $this->assertInstanceOf(User::class, $res);
            $this->assertDatabaseHas('users', [
                'email'=>$res->email,
                'id'=>$res->getKey()
            ]);
        }
    }
}
