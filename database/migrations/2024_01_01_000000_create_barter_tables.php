<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel-tabel utama website BarterBekas:
     * barang (items), penawaran barter (offers), pesan, wishlist, penilaian.
     */
    public function up(): void
    {
        // Barang bekas yang diunggah pengguna (menunggu verifikasi admin)
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('kategori', 30);
            $table->string('kondisi', 10); // Baik | Cukup | Kurang
            $table->double('lat');
            $table->double('lng');
            $table->string('status', 12)->default('pending'); // pending | tersedia | ditolak | ditukar
            $table->string('alasan_tolak')->nullable();
            $table->timestamps();
        });

        // Penawaran barter: pengaju menukarkan offered_item dengan target_item milik penerima
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('target_item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('offered_item_id')->constrained('items')->cascadeOnDelete();
            $table->text('catatan')->nullable();
            $table->string('status', 12)->default('menunggu'); // menunggu | diterima | ditolak | dibatalkan | selesai
            // Sengketa (dispute) disimpan pada penawaran terkait
            $table->foreignId('dispute_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('dispute_alasan')->nullable();
            $table->timestamp('dispute_at')->nullable();
            $table->boolean('dispute_selesai')->default(false);
            $table->text('penyelesaian')->nullable();
            $table->timestamps();
        });

        // Pesan antarpengguna
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('to_user_id')->constrained('users')->cascadeOnDelete();
            $table->text('teks');
            $table->timestamps();
        });

        // Wishlist barang
        Schema::create('wishlist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'item_id']);
        });

        // Penilaian mitra barter (bintang 1-5) setelah penukaran selesai
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained('offers')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users'); // pengguna yang dinilai
            $table->foreignId('penilai_id')->constrained('users'); // pengguna yang menilai
            $table->unsignedTinyInteger('bintang'); // 1..5
            $table->timestamps();
            $table->unique(['offer_id', 'penilai_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
        Schema::dropIfExists('wishlist');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('items');
    }
};
