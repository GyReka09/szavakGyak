<?php

use App\Models\Property;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Symfony\Component\Clock\now;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained();
            $table->text('description');
            $table->timestamp('date');
            $table->boolean('loan_free');
            $table->integer('price');
            $table->string('pictureUrl', 255);
            $table->timestamps();
        });
        Property::create(["category_id" => 1, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 2, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 4, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 5, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 3, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 2, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 1, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 3, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 4, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 5, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 5, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 5, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 1, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
        Property::create(["category_id" => 1, "description" => "Szép ház", "date" => now(), "loan_free" => true, "price" => 15000, "pictureUrl" => "hajó"]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
