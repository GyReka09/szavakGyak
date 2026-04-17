<?php

use App\Models\Category;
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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->enum('category_name', ['ház', 'lakás', 'építési telek', 'garázs', 'mezőgazdasági épület', 'ipari ingatlan']);
            $table->timestamps();
        });

        Category::create(["category_name" => "ház"]);
        Category::create(["category_name" => "lakás"]);
        Category::create(["category_name" => "építési telek"]);
        Category::create(["category_name" => "garázs"]);
        Category::create(["category_name" => "mezőgazdasági épület"]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
