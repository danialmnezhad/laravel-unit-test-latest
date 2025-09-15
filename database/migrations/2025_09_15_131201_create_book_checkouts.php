<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('book_checkouts', function (Blueprint $table) {
            $table->id();
            foreach(['user_id'=>'users', 'book_id'=>'books'] as $fk=>$lt){
              $table->bigInteger($fk)->unsigned();
              $table->foreign($fk)->references('id')->on($lt)->onDelete('cascade')
               ->onUpdate('cascade');  
            }
            $table->timestamp('due_date');
            $table->timestamp('return_datetime')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_checkouts');
    }
};
