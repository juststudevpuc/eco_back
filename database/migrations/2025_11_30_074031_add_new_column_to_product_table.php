<?php

use Illuminate\Database\Migrations\Migration;
use MongoDB\Laravel\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $collection) {
            //
            $collection->objectId("category_id");
            $collection->index("category_id");

            $collection->objectId("productDetail_id");
            $collection->index("productDetail_id");

            $collection->string("image")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $collection) {
            //
            $collection->dropColumn("category_id");
            $collection->dropColumn("productDetail_id");
            $collection->dropColumn("image");
        });
    }
};
