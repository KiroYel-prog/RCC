<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('middle_name')->nullable()->after('last_name');
            $table->date('birthdate')->nullable()->after('phone');
            $table->enum('gender', ['male','female','other'])->nullable()->after('birthdate');
            $table->string('address')->nullable()->after('gender');
            $table->string('city')->nullable()->after('address');
            $table->string('province')->nullable()->after('city');
            $table->string('zip_code')->nullable()->after('province');
            $table->decimal('address_lat', 10, 7)->nullable()->after('zip_code');
            $table->decimal('address_lng', 10, 7)->nullable()->after('address_lat');
            $table->string('google_id')->nullable()->after('address_lng');
            $table->string('facebook_id')->nullable()->after('google_id');
            $table->string('avatar')->nullable()->after('facebook_id');
            $table->string('oauth_provider')->nullable()->after('avatar');
        });

        // Make password nullable via raw SQL (avoids doctrine/dbal dependency)
        DB::statement('ALTER TABLE users MODIFY password VARCHAR(255) NULL');
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name','last_name','middle_name',
                'birthdate','gender','address','city','province','zip_code',
                'address_lat','address_lng',
                'google_id','facebook_id','avatar','oauth_provider',
            ]);
        });
        DB::statement('ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL');
    }
};
