<?php

use App\Models\Admission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->string('access_token', 36)->nullable()->after('status');
        });

        Admission::whereNull('access_token')->each(function (Admission $admission) {
            $admission->updateQuietly(['access_token' => (string) Str::uuid()]);
        });
    }

    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->dropColumn('access_token');
        });
    }
};