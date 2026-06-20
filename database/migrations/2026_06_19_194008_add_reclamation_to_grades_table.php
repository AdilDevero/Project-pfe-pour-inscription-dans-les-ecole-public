<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            // Réclamation: null = aucune, 'enregistre' = soumise
            $table->string('reclamation_status')->nullable()->after('pts_jury');
            // Admin response fields
            $table->double('note_trouvee')->nullable()->after('reclamation_status');
            $table->string('reponse')->nullable()->after('note_trouvee');
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn(['reclamation_status', 'note_trouvee', 'reponse']);
        });
    }
};
