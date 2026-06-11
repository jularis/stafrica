<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('producteurs', function (Blueprint $table) {
            $table->unsignedBigInteger('cooperative_id')->nullable()->after('programme_id');
        });

        // Populate producteurs.cooperative_id via localite -> section -> cooperative
        DB::statement('
            UPDATE producteurs p
            JOIN localites l ON p.localite_id = l.id
            JOIN sections s ON l.section_id = s.id
            SET p.cooperative_id = s.cooperative_id
        ');

        Schema::table('parcelles', function (Blueprint $table) {
            $table->unsignedBigInteger('cooperative_id')->nullable()->after('producteur_id');
        });

        // Populate parcelles.cooperative_id from producteur
        DB::statement('
            UPDATE parcelles pa
            JOIN producteurs p ON pa.producteur_id = p.id
            SET pa.cooperative_id = p.cooperative_id
        ');
    }

    public function down(): void
    {
        Schema::table('producteurs', function (Blueprint $table) {
            $table->dropColumn('cooperative_id');
        });

        Schema::table('parcelles', function (Blueprint $table) {
            $table->dropColumn('cooperative_id');
        });
    }
};
