<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1 room chat per (barang, pembeli). Penjual = pemilik barang.
        Schema::create('conversations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $t->unsignedInteger('agreed_price')->nullable();   // harga hasil nego yang disepakati
            $t->timestamp('last_message_at')->nullable();
            $t->timestamps();
            $t->unique(['product_id', 'buyer_id']);
        });

        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('type')->default('text');               // text | offer | system
            $t->text('body')->nullable();
            $t->unsignedInteger('amount')->nullable();         // nominal tawaran
            $t->string('offer_status')->nullable();            // pending | accepted | rejected | expired
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
            $t->index(['conversation_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
