<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        //which services each mama fua offers
        Schema::create('mama_fua_profile_services',function (Blueprint $t) {
            $t->foreignId('mama_fua_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->primary(['mama_fua_profile_id','service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mama_fua_profile_services');
    }
};