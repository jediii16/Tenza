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
        Schema::table('pets', function (Blueprint $table) {
            if (!Schema::hasColumn('pets', 'breed')) {
                $table->string('breed')->after('species');
            }
            if (!Schema::hasColumn('pets', 'age')) {
                $table->integer('age')->after('breed');
            }
            if (!Schema::hasColumn('pets', 'sex')) {
                $table->string('sex')->after('age');
            }
            if (!Schema::hasColumn('pets', 'owner_contact')) {
                $table->string('owner_contact')->after('owner_name');
            }
            if (!Schema::hasColumn('pets', 'visit_reason')) {
                $table->string('visit_reason')->after('owner_contact');
            }
            if (!Schema::hasColumn('pets', 'status')) {
                $table->string('status')->after('visit_reason');
            }
            if (!Schema::hasColumn('pets', 'date_of_visit')) {
                $table->date('date_of_visit')->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropColumn([
                'breed', 'age', 'sex', 'owner_contact', 
                'visit_reason', 'status', 'date_of_visit'
            ]);
        });
    }
};
