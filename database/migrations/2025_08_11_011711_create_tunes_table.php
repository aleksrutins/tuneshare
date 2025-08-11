<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tunes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string("name");
            $table->string("type")->index();
            $table->string("source")->nullable();
            $table->text("background")->nullable();
            $table->longText("abc")->nullable();
            $table->string("sheet_music_path")->nullable();
            $table->string("chords_path")->nullable();

            $table->foreignIdFor(User::class)->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tunes');
    }
};
