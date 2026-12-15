<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('username')->nullable()->unique();
            $table->string('email')->nullable()->change();
        });

        DB::table('admins')
            ->select('id', 'email')
            ->orderBy('id')
            ->chunkById(100, function ($admins): void {
                foreach ($admins as $admin) {
                    $username = explode('@', (string) $admin->email, 2)[0] ?: 'admin'.$admin->id;
                    $candidate = $username;
                    $suffix = 1;

                    while (DB::table('admins')->where('username', $candidate)->exists()) {
                        $suffixText = '_'.$suffix++;
                        $candidate = substr($username, 0, 255 - strlen($suffixText)).$suffixText;
                    }

                    DB::table('admins')
                        ->where('id', $admin->id)
                        ->update(['username' => $candidate]);
                }
            });

        Schema::table('admins', function (Blueprint $table) {
            $table->string('username')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropUnique('admins_username_unique');
            $table->dropColumn('username');
        });

        DB::table('admins')
            ->whereNull('email')
            ->select('id')
            ->orderBy('id')
            ->chunkById(100, function ($admins): void {
                foreach ($admins as $admin) {
                    $email = 'admin-'.$admin->id.'@admins.invalid';
                    $suffix = 1;

                    while (DB::table('admins')->where('email', $email)->exists()) {
                        $email = 'admin-'.$admin->id.'-'.$suffix++.'@admins.invalid';
                    }

                    DB::table('admins')
                        ->where('id', $admin->id)
                        ->update(['email' => $email]);
                }
            });

        Schema::table('admins', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });
    }
};
