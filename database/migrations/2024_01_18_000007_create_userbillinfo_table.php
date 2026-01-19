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
        Schema::create('userbillinfo', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->string('username', 128)->nullable();
            $table->string('planName', 128)->nullable();
            $table->integer('hotspot_id')->nullable();
            $table->string('hotspotlocation', 32)->nullable();
            $table->string('contactperson', 200)->nullable();
            $table->string('company', 200)->nullable();
            $table->string('email', 200)->nullable();
            $table->string('phone', 200)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('city', 200)->nullable();
            $table->string('state', 200)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('zip', 200)->nullable();
            $table->string('paymentmethod', 200)->nullable();
            $table->string('cash', 200)->nullable();
            $table->string('creditcardname', 200)->nullable();
            $table->string('creditcardnumber', 200)->nullable();
            $table->string('creditcardverification', 200)->nullable();
            $table->string('creditcardtype', 200)->nullable();
            $table->string('creditcardexp', 200)->nullable();
            $table->string('notes', 200)->nullable();
            $table->string('changeuserbillinfo', 128)->nullable();
            $table->string('lead', 200)->nullable();
            $table->string('coupon', 200)->nullable();
            $table->string('ordertaker', 200)->nullable();
            $table->string('billstatus', 200)->nullable();
            $table->date('lastbill')->nullable();
            $table->date('nextbill')->nullable();
            $table->integer('nextinvoicedue')->nullable();
            $table->integer('billdue')->nullable();
            $table->string('postalinvoice', 8)->nullable();
            $table->string('faxinvoice', 8)->nullable();
            $table->string('emailinvoice', 8)->nullable();
            $table->integer('batch_id')->nullable();
            $table->dateTime('creationdate')->nullable();
            $table->string('creationby', 128)->nullable();
            $table->dateTime('updatedate')->nullable();
            $table->string('updateby', 128)->nullable();
            
            $table->index('username');
            $table->index('planName');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('userbillinfo');
    }
};
