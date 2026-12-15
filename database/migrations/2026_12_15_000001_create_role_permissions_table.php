<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role', 20)->unique();
            $table->boolean('can_create_project')->default(true);
            $table->boolean('can_replay')->default(true);
            $table->boolean('can_stress_test')->default(true);
            $table->boolean('can_delete_events')->default(true);
            $table->boolean('can_use_live_shooter')->default(true);
            $table->timestamps();
        });

        DB::table('role_permissions')->insert([
            'role' => 'user',
            'can_create_project' => true,
            'can_replay' => true,
            'can_stress_test' => true,
            'can_delete_events' => true,
            'can_use_live_shooter' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
