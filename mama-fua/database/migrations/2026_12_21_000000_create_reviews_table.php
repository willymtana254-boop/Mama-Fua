<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $t){
            $t->id();
            $t->foreignId('service_request_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('mama_fua_profile_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->text('comment')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};