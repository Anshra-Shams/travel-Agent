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
        if (!Schema::hasTable('service_components')) {
            Schema::create('service_components', function (Blueprint $table) {
                $table->id();

                $table->foreignId('service_type_id')
                    ->constrained('service_types')
                    ->cascadeOnDelete();

                $table->string('category')->default('Other');
                $table->string('name');

                $table->decimal('price', 12, 2)->default(0);

                $table->string('price_type')->default('fixed');

                $table->unsignedInteger('duration')->nullable();

                $table->text('description')->nullable();

                $table->text('terms_conditions')->nullable();

                $table->string('status')->default('active');

                $table->unsignedInteger('sort_order')->default(0);

                $table->timestamps();
            });

            return;
        }

        /*
         * The service_components table already exists.
         * Add only the columns that are missing.
         */
        Schema::table('service_components', function (Blueprint $table) {
            if (!Schema::hasColumn('service_components', 'category')) {
                $table->string('category')->default('Other')->after('service_type_id');
            }

            if (!Schema::hasColumn('service_components', 'price')) {
                $table->decimal('price', 12, 2)->default(0)->after('description');
            }

            if (!Schema::hasColumn('service_components', 'price_type')) {
                $table->string('price_type')->default('fixed')->after('price');
            }

            if (!Schema::hasColumn('service_components', 'duration')) {
                $table->unsignedInteger('duration')->nullable()->after('price_type');
            }

            if (!Schema::hasColumn('service_components', 'terms_conditions')) {
                $table->text('terms_conditions')->nullable()->after('duration');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('service_components')) {
            return;
        }

        Schema::table('service_components', function (Blueprint $table) {
            $columns = [
                'category',
                'price',
                'price_type',
                'duration',
                'terms_conditions',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('service_components', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
