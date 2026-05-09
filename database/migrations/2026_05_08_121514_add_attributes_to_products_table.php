<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('size')->nullable()->after('description');
            $table->string('color')->nullable()->after('size');
            $table->decimal('weight', 8, 2)->nullable()->after('color');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['size', 'color', 'weight']);
        });
    }
};