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
        Schema::table('contact_addresses', function (Blueprint $table) {
            $table->string('additional_bank_title')->nullable()->after('bank_name');
            $table->string('additional_bank_number')->nullable()->after('additional_bank_title');
            $table->string('additional_bank_name')->nullable()->after('additional_bank_number');
            $table->boolean('additional_bank_is_active')->default(false)->after('additional_bank_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_addresses', function (Blueprint $table) {
            $table->dropColumn([
                'additional_bank_title',
                'additional_bank_number',
                'additional_bank_name',
                'additional_bank_is_active',
            ]);
        });
    }
};
