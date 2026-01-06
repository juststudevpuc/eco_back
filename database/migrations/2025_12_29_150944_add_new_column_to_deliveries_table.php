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
        Schema::table('deliveries', function (Blueprint $collection) {
            //
            $collection->objectId("order_id");
            $collection->index("order_id");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $collection) {
            //
            $collection->dropColumn("order_id");
        });
    }
};
