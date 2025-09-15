<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public static function get_titles(){
        return [
            'history book',
            'science book'
        ];
    }
    public static function get_authors(){
        return [
            'danial mnezhad', 
            'famous author',
        ];
    }
    public function definition(): array
    {
        return [
            'title'=>'some title',
            'description'=>'some description',
            'is_available'=>1,
            'image_path'=>'',
            'author'=>'some author'
        ];
    }
}
