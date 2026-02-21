<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('table_reservations', function (Blueprint $table) {
            $table->dateTime('end_at')->nullable()->after('end_time');
        });
    }


    public function down()
    {
        Schema::table('table_reservations', function (Blueprint $table) {
            $table->dropColumn('end_at');
        });
    }

};
