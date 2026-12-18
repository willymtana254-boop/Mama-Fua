<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void
    {
        Schema::table('users',function(Blueprint $t){
            $t->string('role') ->default('client');// client | mama_fua | admin
        });

        schema::create('mama_fua_profiles',function(Blueprint $t) {
            $t->id()
            ->foreignId('user_id')->constained()->cascadeOnDelete();
            $t->string('phone');
            $t->string('area');
            $t->string('services');
            $t->text('bio')->nullable();
            $t->timestamps();
        });

        Schema::create('services_requests', function(Blueprint $t) {
            $t->id();
            $t->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('mama_fua_profile_id')->constrained()->cascadeOnDelete();
            $t->string('services');
            $t->string('size')->default('Medium');
            $t->date('day');
            $t->string('time');
            $t->string('location');
            $t->string('status')->default('new'); //new | accepted | done | cancelled
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
        Schema::dropIfExists('mama_fua_profile');
        Schema::table('users', fn(Blueprint $t) => $t->dropColumn('role'));
    }

};
