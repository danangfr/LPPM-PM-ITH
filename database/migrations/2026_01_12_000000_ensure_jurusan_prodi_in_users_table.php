<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'jurusan_id')) {
                $table->unsignedBigInteger('jurusan_id')->nullable()->after('role');
                $table->foreign('jurusan_id')->references('id')->on('jurusan')->onDelete('set null');
            }
            
            if (!Schema::hasColumn('users', 'program_studi_id')) {
                $table->unsignedBigInteger('program_studi_id')->nullable()->after('jurusan_id');
                $table->foreign('program_studi_id')->references('id')->on('program_studi')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // We generally don't want to drop these if they were intended to be there, 
        // but for completeness:
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'program_studi_id')) {
                $table->dropForeign(['program_studi_id']);
                $table->dropColumn('program_studi_id');
            }
            if (Schema::hasColumn('users', 'jurusan_id')) {
                $table->dropForeign(['jurusan_id']);
                $table->dropColumn('jurusan_id');
            }
        });
    }
};
