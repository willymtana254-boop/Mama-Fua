<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up():void{
        Schema::create('services',function(Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedInteger('price')->default(0); //KES
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::table('service_requests', function (Blueprint $t) {
            $t->json('service_ids')->nullable();
            $t->string('estate')->nullable();
            $t->string('location_link')->nullable();
            $t->boolean('brings_supplies')->default(false);
            $t->unsignedInteger('total')->default(0);
        });
        
        Schema::table('mama_fua_profiles', function(Blueprint $t) {
            $t->string('id_photo')->nullable();
            $t->string('reject_reason')->nullable();
        });   
    }

    public function down(): void
    {
        Schema::table('mama_fua_profiles',fn (Blueprint $t) => $t->dropColumn(['id_photo','reject_reason']));
        Schema::table('service_requests',fn(Blueprint $t) => $t->dropColumn(['service_ids','estate','location_link','brings_supplies','total']));
        Schema::dropIfExists('services');
    }
};