<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dossier_medical', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->text('antecedents_medicaux')->nullable();
            $table->text('allergies')->nullable();
            $table->text('traitements_en_cours')->nullable();
            $table->string('groupe_sanguin')->nullable();
            $table->string('assurance_maladie')->nullable();
            $table->text('notes_importantes')->nullable();
            $table->text('vaccinations')->nullable();
            $table->text('hospitalisations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dossier_medical');
    }
};
