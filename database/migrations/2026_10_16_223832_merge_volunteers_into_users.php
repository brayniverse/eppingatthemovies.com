<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Copy volunteers into users, then drop the volunteers table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('password')->nullable()->change();
        });

        DB::table('volunteers')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->each(function (object $volunteer) {
                $existingUser = DB::table('users')->where('email', $volunteer->email)->first();

                if ($existingUser) {
                    if ($existingUser->phone === null) {
                        DB::table('users')->where('id', $existingUser->id)->update(['phone' => $volunteer->phone]);
                    }

                    return;
                }

                DB::table('users')->insert([
                    'name' => $volunteer->full_name,
                    'email' => $volunteer->email,
                    'phone' => $volunteer->phone,
                    'password' => null,
                    'created_at' => $volunteer->created_at,
                    'updated_at' => $volunteer->updated_at,
                ]);
            });

        Schema::drop('volunteers');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};
