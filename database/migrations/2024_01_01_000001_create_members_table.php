<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Personal
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('Bangladesh');
            $table->string('profession')->nullable();
            // Society
            $table->string('membership_type')->default('general'); // general, lifetime, honorary
            $table->text('bird_animal_interest')->nullable();
            $table->text('experience')->nullable();
            $table->text('notes')->nullable();
            // Documents
            $table->string('profile_image')->nullable();
            $table->string('identity_document')->nullable();
            // Membership
            $table->string('membership_number')->nullable()->unique();
            $table->date('membership_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->json('additional_fields')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('membership_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
