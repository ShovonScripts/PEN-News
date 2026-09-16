<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_histories', function (Blueprint $table) {
            $table->id();
            // Nullable + nullOnDelete so the audit trail outlives the ad itself
            $table->foreignId('advertisement_id')->nullable()->constrained('advertisements')->nullOnDelete();
            $table->string('ad_title')->nullable(); // snapshot; survives ad deletion
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action'); // created|updated|toggled|deleted
            $table->json('changes')->nullable(); // [{field, old, new}]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_histories');
    }
};
