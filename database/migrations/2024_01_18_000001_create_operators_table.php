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
        Schema::create('operators', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('username', 32)->unique();
            $table->string('password', 95);
            $table->string('firstname', 32);
            $table->string('lastname', 32);
            $table->string('title', 32);
            $table->string('department', 32);
            $table->string('company', 32);
            $table->string('phone1', 32);
            $table->string('phone2', 32);
            $table->string('email1', 32);
            $table->string('email2', 32);
            $table->string('messenger1', 32);
            $table->string('messenger2', 32);
            $table->string('notes', 128);
            $table->dateTime('lastlogin')->nullable();
            $table->dateTime('creationdate')->nullable();
            $table->string('creationby', 128)->nullable();
            $table->dateTime('updatedate')->nullable();
            $table->string('updateby', 128)->nullable();
            
            $table->index('username');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operators');
    }
};
