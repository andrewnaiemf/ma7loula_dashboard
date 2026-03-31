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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('repaire_installation_service')->default(false);
            $table->double('tax_percentage')->default(10);
            $table->longText('about_us')->nullable();
            
            $table->longText('privacy_policy')->nullable();
            $table->longText('terms_and_conditions')->nullable();

            $table->longText('question1')->nullable();
            $table->longText('answer1')->nullable();

            $table->longText('question2')->nullable();
            $table->longText('answer2')->nullable();


            $table->longText('question3')->nullable();
            $table->longText('answer3')->nullable();


            $table->longText('question4')->nullable();
            $table->longText('answer4')->nullable();


            $table->longText('question5')->nullable();
            $table->longText('answer5')->nullable();


            $table->longText('question6')->nullable();
            $table->longText('answer6')->nullable();   
            
            $table->longText('question7')->nullable();
            $table->longText('answer7')->nullable(); 

            $table->longText('question8')->nullable();
            $table->longText('answer8')->nullable();

            $table->longText('question9')->nullable();
            $table->longText('answer9')->nullable();

            $table->longText('question10')->nullable();
            $table->longText('answer10')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
