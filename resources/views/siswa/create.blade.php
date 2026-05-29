@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-slate-50 py-10 px-4">
    <div class="mx-auto max-w-4xl">
        <div class="flex flex-col gap-6 rounded-[28px] border border-slate-200 bg-white p-8 shadow-sm">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-semibold text-slate-900">Tambah Siswa</h1>
                    <p class="mt-2 text-slate-600">Isi data siswa baru dengan lengkap untuk memudahkan pengelolaan.</p>
                </div>

                <a href="{{ route('siswa.index') }}"
                   class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-slate-100 px-5 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-200">
                    Kembali
                </a>
            </div>

            <div class="rounded-[24px] border border-slate-200 bg-slate-50 p-7">
                <form action="{{ route('siswa.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid gap-6 lg:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Siswa</label>
                            <input type="text"
                                   name="nama"
                                   value="{{ old('nama') }}"
                                   class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-700 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                                   placeholder="Masukkan nama siswa">
                            @error('nama')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">NIS</label>
                            <input type="text"
                                   name="nis"
                                   value="{{ old('nis') }}"
                                   class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-700 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                                   placeholder="Masukkan NIS">
                            @error('nis')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Kelas</label>
                            <input type="text"
                                   name="kelas"
                                   value="{{ old('kelas') }}"
                                   class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-700 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                                   placeholder="Contoh: XII RPL 1">
                            @error('kelas')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Jurusan</label>
                            <input type="text"
                                   name="jurusan"
                                   value="{{ old('jurusan') }}"
                                   class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-700 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                                   placeholder="Contoh: Rekayasa Perangkat Lunak">
                            @error('jurusan')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('siswa.index') }}"
                           class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                            Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-slate-800">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection