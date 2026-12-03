<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('buyer_id')->constrained('users');
            $t->foreignId('seller_id')->constrained('users');
            $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('price');                 // harga final (bisa hasil nego)
            $t->string('payment_method');                 // qris | cod
            $t->string('status')->default('pending_payment');
            $t->string('proof_path')->nullable();         // bukti bayar QRIS
            $t->string('meeting_point')->nullable();      // titik temu COD / serah terima
            $t->text('note')->nullable();
            $t->timestamp('expires_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
            $t->index(['buyer_id', 'status']);
            $t->index(['seller_id', 'status']);
        });

        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('reviewer_id')->constrained('users');
            $t->foreignId('seller_id')->constrained('users');
            $t->unsignedTinyInteger('rating');
            $t->text('comment')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('orders');
    }
};
