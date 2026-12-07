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
        Schema::table('company_branches', function (Blueprint $table) {
            //
            $table->string('branch_pic_name')->nullable()->after('branch_phone');
            $table->string('branch_pic_position')->nullable()->after('branch_pic_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_branches', function (Blueprint $table) {
            //
            $table->dropColumn(['branch_pic_name', 'branch_pic_position']);
        });
    }
};
