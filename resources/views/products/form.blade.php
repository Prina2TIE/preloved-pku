
@extends('layouts.app')

@section('title', $product->exists ? 'Ubah Barang' : 'Jual Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        <h2 class="display mb-1">
            {{ $product->exists ? 'Ubah barang' : 'Jual barangmu' }}
        </h2>

        <p class="text-muted">
            Setiap barang hanya 1 stok. Setelah ada yang membeli, barang otomatis hilang dari etalase.
        </p>

        <form method="POST"
              enctype="multipart/form-data"
              class="box"
              action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">

            @csrf

            @if($product->exists)
                @method('PUT')
            @endif

            {{-- Judul Barang --}}
            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input
                    name="title"
                    value="{{ old('title', $product->title) }}"
                    class="form-control"
                    maxlength="120"
                    required>
            </div>

            {{-- Kategori dan Kondisi --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="category_id" class="form-select" required>
                        <option value="">Pilih...</option>

                        @foreach($categories as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected(old('category_id', $product->category_id) == $c->id)>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kondisi</label>

                    <select name="condition" class="form-select">
                        @foreach($conditions as $k => $v)
                            <option
                                value="{{ $k }}"
                                @selected(old('condition', $product->condition) === $k)>
                                {{ $v }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Harga, Ukuran, dan Merek --}}
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga (Rp)</label>

                    <input
                        type="number"
                        name="price"
                        id="price"
                        data-rupiah="#priceOut"
                        value="{{ old('price', $product->price) }}"
                        class="form-control"
                        min="1000"
                        required>

                    <small class="text-muted" id="priceOut"></small>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Ukuran</label>

                    <input
                        name="size"
                        value="{{ old('size', $product->size) }}"
                        class="form-control"
                        placeholder="M / 41 / 30">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Merek</label>

                    <input
                        name="brand"
                        value="{{ old('brand', $product->brand) }}"
                        class="form-control">
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-3">
                <label class="form-label">
                    Deskripsi (jujur soal minus ya)
                </label>

                <textarea
                    name="description"
                    rows="4"
                    class="form-control"
                    required>{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Kecamatan dan Titik COD --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kecamatan (Pekanbaru)</label>

                    <select name="kecamatan" class="form-select" required>
                        <option value="">Pilih...</option>

                        @foreach($kecamatan as $k)
                            <option
                                @selected(old('kecamatan', $product->kecamatan ?: auth()->user()->kecamatan) === $k)>
                                {{ $k }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Titik temu COD (opsional)</label>

                    <select name="meeting_point" class="form-select">
                        <option value="">— bebas, atur lewat chat —</option>

                        @foreach($meetingPoints as $kec => $pts)
                            <optgroup label="{{ $kec }}">
                                @foreach($pts as $pt)
                                    <option
                                        @selected(old('meeting_point', $product->meeting_point) === $pt)>
                                        {{ $pt }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Bisa Ditawar --}}
            <div class="form-check form-switch mb-3">
                <input type="hidden" name="negotiable" value="0">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="negotiable"
                    value="1"
                    id="ng"
                    @checked(old('negotiable', $product->negotiable))>

                <label class="form-check-label" for="ng">
                    Bisa ditawar
                </label>
            </div>

            {{-- Upload Foto --}}
            <div class="mb-3">
                <label class="form-label">
                    Foto (maks 5,
                    {{ $product->exists ? 'tambah foto baru' : 'wajib minimal 1' }})
                </label>

                <input
                    type="file"
                    name="images[]"
                    class="form-control"
                    accept="image/*"
                    multiple
                    data-preview="#prev">

                <div id="prev" class="mt-2"></div>
            </div>

            {{-- Foto yang Sudah Ada --}}
            @if($product->exists && $product->images->count())
                <div class="mb-3">
                    <label class="form-label d-block">
                        Foto saat ini (centang untuk hapus)
                    </label>

                    @foreach($product->images as $img)
                        <label class="me-2 text-center">
                            <img class="thumb" src="{{ $img->url }}">
                            <br>

                            <input
                                type="checkbox"
                                name="remove_images[]"
                                value="{{ $img->id }}">
                        </label>
                    @endforeach
                </div>
            @endif

            {{-- Tombol --}}
            <div class="d-flex gap-2">
                <button class="btn btn-dark px-4">
                    {{ $product->exists ? 'Simpan' : 'Pasang barang' }}
                </button>

                <a class="btn btn-link" href="{{ url()->previous() }}">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
