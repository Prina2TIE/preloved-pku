<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Setiap baris = 1 barang unik (stok selalu 1). Status menggantikan kolom stok.
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();   // penjual
            $t->foreignId('category_id')->constrained();
            $t->string('title');
            $t->text('description');
            $t->unsignedInteger('price');
            $t->boolean('negotiable')->default(true);
            $t->string('condition')->default('baik');     // seperti_baru | baik | cukup
            $t->string('size')->nullable();
            $t->string('brand')->nullable();
            $t->string('kecamatan');                      // wajib salah satu kecamatan Pekanbaru
            $t->string('meeting_point')->nullable();      // titik temu COD yang disarankan
            $t->string('status')->default('available');   // available | reserved | sold | hidden
            $t->unsignedInteger('views')->default(0);
            $t->timestamps();
            $t->index(['status', 'kecamatan']);
        });

        Schema::create('product_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->unsignedTinyInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('wishlists', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};
