<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('client'); // client | mama_fua | admin
        });

        Schema::create('mama_fua_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('phone');
            $t->string('area');
            $t->string('services');
            $t->text('bio')->nullable();
            $t->string('status')->default('pending'); // pending | approved | rejected | suspended
            $t->timestamps();
        });

        Schema::create('service_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('mama_fua_profile_id')->constrained()->cascadeOnDelete();
            $t->string('services');
            $t->string('size')->default('medium');
            $t->date('day');
            $t->string('time');
            $t->string('location');
            $t->text('note')->nullable();
            $t->string('status')->default('new'); // new | accepted | done | cancelled
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
        Schema::dropIfExists('mama_fua_profiles');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};