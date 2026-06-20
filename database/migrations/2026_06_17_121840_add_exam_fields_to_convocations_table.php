<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('convocations', function (Blueprint $table) {
            $table->string('exam_session')->nullable()->after('group_name');
            $table->string('exam_location')->nullable()->after('exam_session');
        });
    }

    public function down(): void
    {
        Schema::table('convocations', function (Blueprint $table) {
            $table->dropColumn(['exam_session', 'exam_location']);
        });
    }
};
