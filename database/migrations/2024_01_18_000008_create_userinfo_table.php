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
        Schema::create('userinfo', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->string('username', 128)->nullable();
            $table->string('firstname', 200)->nullable();
            $table->string('lastname', 200)->nullable();
            $table->string('email', 200)->nullable();
            $table->string('department', 200)->nullable();
            $table->string('company', 200)->nullable();
            $table->string('workphone', 200)->nullable();
            $table->string('homephone', 200)->nullable();
            $table->string('mobilephone', 200)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('city', 200)->nullable();
            $table->string('state', 200)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('zip', 200)->nullable();
            $table->string('notes', 200)->nullable();
            $table->string('changeuserinfo', 128)->nullable();
            $table->string('portalloginpassword', 128)->default('');
            $table->integer('enableportallogin')->default(0);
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
        Schema::dropIfExists('userinfo');
    }
};
