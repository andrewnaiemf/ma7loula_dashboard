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
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('driver_license_image')->nullable()->after('company_licence_image');
            $table->integer('driver_license_no')->nullable()->after('driver_license_image');
            $table->date('driver_license_expire_date')->nullable()->after('driver_license_no');
            $table->string('car_license_image')->nullable()->after('driver_license_expire_date');
            $table->integer('car_license_no')->nullable()->after('car_license_image');
            $table->date('car_license_expire_date')->nullable()->after('car_license_no');
            $table->integer('company_code_winsh')->nullable()->after('car_license_expire_date');
            $table->integer('company_code_emergency')->nullable()->after('company_code_winsh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn([
                'driver_license_image',
                'driver_license_no',
                'driver_license_expire_date',
                'car_license_image',
                'car_license_no',
                'car_license_expire_date',
                'company_code_winsh',
                'company_code_emergency'
            ]);
        });
    }
};
