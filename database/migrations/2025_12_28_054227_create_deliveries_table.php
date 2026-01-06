<?php

use Illuminate\Database\Migrations\Migration;
use MongoDB\laravel\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $collection) {
            $collection->id();
            $collection->string("email");
            $collection->string("phone");
            $collection->string("first_name");
            $collection->string("last_name");
            $collection->string("address");
            $collection->string("province");
            $collection->string("country")->default("cambodia");
            $collection->boolean("status")->default(true);
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
