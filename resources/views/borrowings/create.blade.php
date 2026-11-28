@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/borrowings/create.css') }}">
@endpush

@section('content')

<div class="container borrowings-page">
    <div class="page-header">
        <div>
            <h2 class="page-title">Tambah Peminjaman</h2>
            <p class="page-description">
                Masukkan data anggota, tanggal peminjaman,
                dan buku yang akan dipinjam.
            </p>
        </div>
        <a href="{{ route('borrowings.index') }}" class="btn btn-back">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="borrowingForm"
        action="{{ route('borrowings.store') }}"
        method="POST"
        class="borrowing-form"
    >
        @csrf
        <div class="form-section">
            <h3>Informasi Anggota</h3>
            <div class="form-group">
                <label for="member_search">Cari Nama Anggota</label>
                <input
                    type="text"
                    id="member_search"
                    placeholder="Ketik nama anggota..."
                    autocomplete="off"
                >
                <small>
                    Ketik nama anggota untuk mencari dan memilih anggota.
                </small>
            </div>
            <div class="member-list" id="member-list">
                @forelse ($members as $member)
                    <label
                        class="member-result"
                        data-name="{{ strtolower($member->name) }}"
                    >
                        <input
                            type="radio"
                            name="member_id"
                            value="{{ $member->id }}"
                            {{ old('member_id') == $member->id ? 'checked' : '' }}
                            required
                        >
                        <span>{{ $member->name }}</span>
                    </label>
                @empty
                    <p class="member-not-found">
                        Belum ada data anggota.
                    </p>
                @endforelse
            </div>
            <p class="member-empty" id="member-empty" hidden>
                Anggota tidak ditemukan.
            </p>
        </div>

        <div class="form-section">
            <h3>Informasi Peminjaman</h3>
            <div class="form-group">
                <label for="borrow_date">Tanggal Peminjaman</label>
                <input
                    type="date"
                    name="borrow_date"
                    id="borrow_date"
                    value="{{ old('borrow_date', now()->toDateString()) }}"
                    max="{{ now()->toDateString() }}"
                    required
                >
                <small>
                    Pilih tanggal ketika anggota mulai meminjam buku.
                </small>
            </div>
            <div class="form-group">
                <label for="duration">Durasi Peminjaman</label>
                <input
                    type="text"
                    id="duration"
                    value="7 hari"
                    readonly
                >
                <small>
                    Due date dihitung otomatis oleh sistem,
                    yaitu 7 hari setelah tanggal peminjaman.
                </small>
            </div>
        </div>

        <div class="form-section">
            <div class="section-header">
                <div>
                    <h3>Daftar Buku</h3>
                    <p>
                        Pilih buku dan masukkan jumlah yang dipinjam.
                    </p>
                </div>
                <button
                    type="button"
                    class="btn btn-add"
                    id="add-book"
                >
                    + Tambah Buku
                </button>
            </div>
        @php
            $oldItems = old('items', [
                ['book_id' => '', 'quantity' => 1]
            ]);
        @endphp
        <div id="book-items">
            @foreach ($oldItems as $index => $oldItem)
                @php
                    $selectedBook = $books->firstWhere(
                        'id',
                        $oldItem['book_id'] ?? null
                    );
                @endphp
                <div class="book-item">
                    <div class="form-group book-select">
                        <label>Buku</label>
                        <input
                            type="text"
                            class="book-search-input"
                            placeholder="Cari judul buku..."
                            autocomplete="off"
                            value="{{ $selectedBook?->title ?? '' }}"
                            required
                        >
                        <input
                            type="hidden"
                            class="book-id-input"
                            name="items[{{ $index }}][book_id]"
                            value="{{ $oldItem['book_id'] ?? '' }}"
                        >
                        <div class="book-search-results"></div>
                    </div>
                    <div class="form-group quantity-group">
                        <label>Jumlah</label>
                        <input
                            type="number"
                            name="items[{{ $index }}][quantity]"
                            value="{{ $oldItem['quantity'] ?? 1 }}"
                            min="1"
                            required
                        >
                    </div>
                    <button
                        type="button"
                        class="btn btn-remove"
                    >
                        Hapus
                    </button>
                </div>
            @endforeach
        </div>

        <div class="form-actions">
            <a
                href="{{ route('borrowings.index') }}"
                class="btn btn-back"
            >
                Batal
            </a>
            <button type="submit" class="btn btn-primary">
                Simpan Peminjaman
            </button>
        </div>
    </form>
</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

// Searching Informasi Anggota
const memberSearch = document.getElementById('member_search');
const memberList = document.getElementById('member-list');
const memberEmpty = document.getElementById('member-empty');

if (memberSearch && memberList) {
    memberSearch.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const members = memberList.querySelectorAll('.member-result');
        let found = 0;
        members.forEach(function (member) {
            const name = member.dataset.name || '';
            const match = name.includes(keyword);
            member.style.display = match ? 'flex' : 'none';
            if (match) {
                found++;
            }
        });

        // Tampilkan daftar jika ada kata pencarian dan hasil ditemukan
        if (keyword !== '' && found > 0) {
            memberList.classList.add('show');
        } else {
            memberList.classList.remove('show');
        }

        // Tampilkan pesan jika anggota tidak ditemukan
        if (memberEmpty) {
            memberEmpty.hidden = keyword === '' || found > 0;
        }
    });
}

    // Ambil data buku dari laravel
    const availableBooks = @json(
        $books->map(function ($book) {
            return [
                'id' => $book->id,
                'title' => $book->title,
                'stock' => $book->stock
            ];
        })->values()
    );

    // Elemen Daftar Buku
    let bookIndex = {{ count($oldItems) }};

    const addBookButton = document.getElementById('add-book');
    const bookContainer = document.getElementById('book-items');

    // Fungsi Pencarian Buku
    function searchBooks(input) {

        const item = input.closest('.book-item');
        const hiddenInput = item.querySelector('.book-id-input');
        const results = item.querySelector('.book-search-results');
        const keyword = input.value.toLowerCase().trim();

        // Hapus ID buku sebelumnya jika input berubah
        hiddenInput.value = '';
        results.innerHTML = '';
        if (keyword === '') {
            results.style.display = 'none';
            return;
        }

        const filteredBooks = availableBooks.filter(function (book) {
            return book.title.toLowerCase().includes(keyword);
        });

        if (filteredBooks.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'book-not-found';
            empty.textContent = 'Buku tidak ditemukan.';
            results.appendChild(empty);
        } else {
            filteredBooks.forEach(function (book) {
                const option = document.createElement('button');
                option.type = 'button';
                option.className = 'book-option';
                const title = document.createElement('span');
                title.textContent = book.title;
                const stock = document.createElement('small');
                stock.textContent = 'Stok tersedia: ' + book.stock;
                option.appendChild(title);
                option.appendChild(stock);
                option.addEventListener('click', function () {
                    input.value = book.title;
                    hiddenInput.value = book.id;
                    results.style.display = 'none';
                });
                results.appendChild(option);
            });
        }
        results.style.display = 'block';
    }

    // Event Pencarian Buku
    bookContainer.addEventListener('input', function (event) {
        if (event.target.classList.contains('book-search-input')) {
            searchBooks(event.target);
        }
    });

    // Pencarian Buku
    addBookButton.addEventListener('click', function () {
        const item = document.createElement('div');
        item.className = 'book-item';
        item.innerHTML = `
            <div class="form-group book-select">
                <label>Buku</label>
                <input
                    type="text"
                    class="book-search-input"
                    placeholder="Cari judul buku..."
                    autocomplete="off"
                    required
                >
                <input
                    type="hidden"
                    class="book-id-input"
                    name="items[${bookIndex}][book_id]"
                >
                <div class="book-search-results"></div>
            </div>
            <div class="form-group quantity-group">
                <label>Jumlah</label>
                <input
                    type="number"
                    name="items[${bookIndex}][quantity]"
                    value="1"
                    min="1"
                    required
                >
            </div>
            <button type="button" class="btn btn-remove">
                Hapus
            </button>
        `;
        bookContainer.appendChild(item);
        bookIndex++;
    });

    // Hapus Buku Pilihan
    bookContainer.addEventListener('click', function (event) {
        if (!event.target.classList.contains('btn-remove')) {
            return;
        }
        if (bookContainer.children.length <= 1) {
            alert('Minimal harus ada satu buku.');
            return;
        }
        event.target.closest('.book-item').remove();
    });

    // Validasi Sebelum Submit
    document.getElementById('borrowingForm').addEventListener('submit', function (event) {
        const bookItems = bookContainer.querySelectorAll('.book-item');
        for (const item of bookItems) {
            const bookId = item.querySelector('.book-id-input').value;
            if (!bookId) {
                event.preventDefault();
                alert('Silakan cari dan pilih buku terlebih dahulu.');
                item.querySelector('.book-search-input').focus();
                return;
            }
        }
    });

    // Tutup Hasil Pencariana
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.book-select')) {
            document.querySelectorAll('.book-search-results').forEach(function (result) {
                result.style.display = 'none';
            });
        }
    });
});
</script>
@endsection
