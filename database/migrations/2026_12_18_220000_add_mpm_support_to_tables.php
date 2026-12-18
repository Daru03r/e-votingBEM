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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('has_voted_mpm')->default(false)->after('has_voted');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->string('election_type', 10)->default('bem')->after('id')->index();
            $table->string('wakil_name')->nullable()->change();
            $table->dropUnique('candidates_nomor_urut_unique');
            $table->unique(['election_type', 'nomor_urut'], 'candidates_type_nomor_unique');
        });

        Schema::table('votes', function (Blueprint $table) {
            $table->string('election_type', 10)->default('bem')->after('candidate_id')->index();
            $table->dropForeign(['user_id']);
            $table->dropUnique('votes_user_id_unique');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['user_id', 'election_type'], 'votes_user_type_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropUnique('votes_user_type_unique');
            $table->dropForeign(['user_id']);
            $table->unique('user_id', 'votes_user_id_unique');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->dropColumn('election_type');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropUnique('candidates_type_nomor_unique');
            $table->unique('nomor_urut', 'candidates_nomor_urut_unique');
            $table->string('wakil_name')->nullable(false)->change();
            $table->dropColumn('election_type');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('has_voted_mpm');
        });
    }
};
