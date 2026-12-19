<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('github_id')->nullable()->unique()->after('email');
            // People who sign up with GitHub have no password.
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        // An unusable random hash keeps these accounts, but nobody can log in with it.
        DB::table('users')->whereNull('password')->update(['password' => bcrypt(Str::random(40))]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['github_id']);
            $table->dropColumn('github_id');
            $table->string('password')->nullable(false)->change();
        });
    }
};
