<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('sites', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('business_name');
            $t->string('city')->nullable();
            $t->json('inputs')->nullable();
            $t->json('candidates')->nullable();
            $t->json('extracted')->nullable();
            $t->json('questions')->nullable();
            $t->json('confirmed')->nullable();
            $t->json('content')->nullable();
            $t->string('status')->default('collecting');
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });
        Schema::create('site_sources', function (Blueprint $t) {
            $t->id();
            $t->foreignId('site_id')->constrained()->cascadeOnDelete();
            $t->string('kind');
            $t->string('label');
            $t->longText('text')->nullable();
            $t->string('path')->nullable();
            $t->string('status')->default('ok');
            $t->text('note')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('site_sources'); Schema::dropIfExists('sites'); }
};

