<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;



return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Category::class);
            $table->string('product_name');
$table->json('image')->nullable();

            $table->tinyInteger('discount_type')->comment('0-percentage,1-fix')->nullable();
            $table->float('price');
            $table->float('discount')->comment('how many discount')->nullable();
            $table->tinyInteger('status')->default(1)->comment('0-inactive,1-active');
                        $table->text('desc_text')->nullable(); // Change the column name as needed

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
