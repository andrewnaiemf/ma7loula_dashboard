<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Doctrine\DBAL\Types\Type;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, modify the column types to handle larger numbers
        Schema::table('vendors', function (Blueprint $table) {
            // Drop the columns first
            $table->dropColumn([
                'driver_license_no',
                'car_license_no',
                'company_code_winsh',
                'company_code_emergency'
            ]);
        });
        
        // Then recreate them with bigInteger type
        Schema::table('vendors', function (Blueprint $table) {
            $table->bigInteger('driver_license_no')->nullable()->after('driver_license_image');
            $table->bigInteger('car_license_no')->nullable()->after('car_license_image');
            $table->bigInteger('company_code_winsh')->nullable()->after('car_license_expire_date');
            $table->bigInteger('company_code_emergency')->nullable()->after('company_code_winsh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // First, drop the bigInteger columns
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn([
                'driver_license_no',
                'car_license_no',
                'company_code_winsh',
                'company_code_emergency'
            ]);
        });
        
        // Then recreate them with integer type
        Schema::table('vendors', function (Blueprint $table) {
            $table->integer('driver_license_no')->nullable()->after('driver_license_image');
            $table->integer('car_license_no')->nullable()->after('car_license_image');
            $table->integer('company_code_winsh')->nullable()->after('car_license_expire_date');
            $table->integer('company_code_emergency')->nullable()->after('company_code_winsh');
        });
    }
};
