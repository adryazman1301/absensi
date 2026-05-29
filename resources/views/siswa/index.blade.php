@extends('layouts.app')

@section('content')

<style>
/* ── Fonts ── */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500&family=DM+Sans:wght@300;400;500;600&display=swap');

/* ── Tokens ── */
:root {
    --ink:       #111318;
    --ink-2:     #4a4f5a;
    --ink-3:     #9098a8;
    --ink-4:     #c8cdd6;
    --surface:   #ffffff;
    --surface-2: #f7f8fa;
    --surface-3: #f0f1f5;
    --border:    rgba(0,0,0,0.07);
    --border-2:  rgba(0,0,0,0.04);
    --gold:      #b8974a;
    --gold-soft: rgba(184,151,74,0.1);
    --red:       #c0392b;
    --red-soft:  rgba(192,57,43,0.08);
    --green:     #1a7a50;
    --green-soft:rgba(26,122,80,0.09);
    --radius-sm: 8px;
    --radius:    12px;
    --radius-lg: 18px;
    --radius-xl: 24px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    --shadow:    0 4px 16px rgba(0,0,0,0.07), 0 1px 4px rgba(0,0,0,0.04);
    --shadow-lg: 0 12px 40px rgba(0,0,0,0.1), 0 4px 12px rgba(0,0,0,0.05);
}

.si-wrap {
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    max-width: 1200px;
    margin: 0 auto;
}

/* ════════ PAGE HEADER ════════ */
.si-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
    flex-wrap: wrap;
}

.si-header-left {}

.si-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 8px;
}

.si-eyebrow::before {
    content: '';
    display: block;
    width: 18px;
    height: 1px;
    background: var(--gold);
}

.si-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    font-weight: 500;
    color: var(--ink);
    margin: 0 0 6px;
    letter-spacing: -0.02em;
    line-height: 1.1;
}

.si-header p {
    font-size: 13.5px;
    color: var(--ink-3);
    margin: 0;
    font-weight: 300;
    max-width: 420px;
    line-height: 1.6;
}

.btn-add {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--ink);
    color: #fff;
    border: none;
    border-radius: var(--radius);
    padding: 11px 20px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: opacity 0.18s, transform 0.18s;
    white-space: nowrap;
    flex-shrink: 0;
}

.btn-add:hover { opacity: 0.85; transform: translateY(-1px); }
.btn-add svg { width: 16px; height: 16px; }

/* ════════ ALERT ════════ */
.si-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--green-soft);
    border: 1px solid rgba(26,122,80,0.2);
    border-radius: var(--radius);
    padding: 12px 16px;
    font-size: 13px;
    color: var(--green);
    margin-bottom: 20px;
}

.si-alert svg { width: 16px; height: 16px; flex-shrink: 0; }

/* ════════ MAIN CARD ════════ */
.si-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow);
}

/* Toolbar */
.si-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
    background: var(--surface-2);
    flex-wrap: wrap;
}

.si-show-group {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    color: var(--ink-2);
}

.si-show-group select {
    font-size: 12.5px;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 6px 10px;
    outline: none;
    cursor: pointer;
    transition: border-color 0.15s;
}

.si-show-group select:focus { border-color: var(--gold); }

.si-search {
    position: relative;
    flex-shrink: 0;
}

.si-search input {
    font-size: 12.5px;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 7px 34px 7px 12px;
    width: 220px;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
}

.si-search input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px var(--gold-soft);
}

.si-search input::placeholder { color: var(--ink-4); }

.si-search svg {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    color: var(--ink-3);
    pointer-events: none;
}

/* Table */
.si-table-wrap { overflow-x: auto; }

table.si-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.si-table thead th {
    text-align: left;
    padding: 11px 16px;
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--ink-3);
    background: var(--surface-2);
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

.si-table thead th:first-child { padding-left: 20px; width: 44px; }
.si-table thead th:last-child  { padding-right: 20px; }

.si-table tbody tr {
    border-bottom: 1px solid var(--border-2);
    transition: background 0.12s;
}

.si-table tbody tr:last-child { border-bottom: none; }
.si-table tbody tr:hover { background: var(--surface-2); }

.si-table tbody td {
    padding: 13px 16px;
    color: var(--ink-2);
    vertical-align: middle;
}

.si-table tbody td:first-child { padding-left: 20px; }
.si-table tbody td:last-child  { padding-right: 20px; }

/* Checkbox */
.si-checkbox {
    width: 15px;
    height: 15px;
    border-radius: 4px;
    border: 1.5px solid var(--ink-4);
    accent-color: var(--ink);
    cursor: pointer;
}

/* Row number */
.row-num {
    font-size: 12px;
    color: var(--ink-3);
    font-variant-numeric: tabular-nums;
}

/* Name cell */
.cell-name {
    font-weight: 500;
    color: var(--ink);
    font-size: 13.5px;
}

.cell-nis {
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    color: var(--ink-3);
    font-variant-numeric: tabular-nums;
}

/* Status badge */
.badge-aktif {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: var(--green-soft);
    color: var(--green);
    border-radius: 999px;
    padding: 3px 10px;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.04em;
}

.badge-aktif::before {
    content: '';
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: var(--green);
    flex-shrink: 0;
}

/* Action buttons */
.action-group { display: flex; gap: 6px; align-items: center; }

.btn-edit, .btn-del {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border-radius: var(--radius-sm);
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    border: 1px solid;
    font-family: 'DM Sans', sans-serif;
    transition: background 0.15s, transform 0.15s;
}

.btn-edit:hover, .btn-del:hover { transform: translateY(-1px); }

.btn-edit {
    background: var(--surface-3);
    color: var(--ink-2);
    border-color: var(--border);
}
.btn-edit:hover { background: var(--surface-2); border-color: var(--ink-4); }

.btn-del {
    background: var(--red-soft);
    color: var(--red);
    border-color: rgba(192,57,43,0.15);
}
.btn-del:hover { background: rgba(192,57,43,0.14); }

.btn-edit svg, .btn-del svg { width: 13px; height: 13px; }

/* Empty state */
.si-empty {
    padding: 56px 20px;
    text-align: center;
    color: var(--ink-3);
}

.si-empty svg {
    width: 40px;
    height: 40px;
    color: var(--ink-4);
    display: block;
    margin: 0 auto 12px;
}

.si-empty p { font-size: 13.5px; margin: 0; }

/* ════════ MODAL BASE ════════ */
.modal-inner {
    background: var(--surface);
    border-radius: var(--radius-xl);
    overflow: hidden;
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 28px 28px 0;
}

.modal-header-text {}

.modal-eyebrow {
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 5px;
}

.modal-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 500;
    color: var(--ink);
    margin: 0 0 4px;
    letter-spacing: -0.01em;
}

.modal-header p {
    font-size: 13px;
    color: var(--ink-3);
    margin: 0;
    font-weight: 300;
}

.modal-close {
    width: 32px;
    height: 32px;
    border-radius: var(--radius-sm);
    background: var(--surface-3);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: background 0.15s;
    color: var(--ink-2);
}

.modal-close:hover { background: var(--surface-2); }
.modal-close svg { width: 16px; height: 16px; }

.modal-divider {
    height: 1px;
    background: var(--border);
    margin: 20px 28px 0;
}

.modal-form { padding: 24px 28px 28px; }

.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
}

@media (max-width: 560px) {
    .form-grid-2 { grid-template-columns: 1fr; }
}

.form-field {}

.form-field label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: var(--ink-2);
    letter-spacing: 0.02em;
    margin-bottom: 6px;
}

.form-field input {
    width: 100%;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 9px 12px;
    font-size: 13.5px;
    color: var(--ink);
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
}

.form-field input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px var(--gold-soft);
    background: var(--surface);
}

.form-field input::placeholder { color: var(--ink-4); }

.form-error {
    margin-top: 5px;
    font-size: 11.5px;
    color: var(--red);
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 24px;
    flex-wrap: wrap;
}

.btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--surface);
    color: var(--ink-2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 10px 20px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: background 0.15s;
}
.btn-cancel:hover { background: var(--surface-3); }

.btn-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ink);
    color: #fff;
    border: none;
    border-radius: var(--radius-sm);
    padding: 10px 22px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: opacity 0.15s;
}
.btn-submit:hover { opacity: 0.82; }

.btn-submit-red {
    background: var(--red);
}

/* Delete modal icon */
.delete-icon-wrap {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: var(--red-soft);
    border: 1px solid rgba(192,57,43,0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
}

.delete-icon-wrap svg {
    width: 22px;
    height: 22px;
    color: var(--red);
}
</style>

<div x-data="{ deleteId: null, deleteUrl() { return this.deleteId ? '/siswa/' + this.deleteId : '#'; } }" class="si-wrap">

    {{-- ── Page Header ── --}}
    <div class="si-header">
        <div class="si-header-left">
            <div class="si-eyebrow">Manajemen Siswa</div>
            <h1>Data Siswa</h1>
            <p>Kelola data siswa secara terstruktur dengan tampilan tabel modern dan profesional.</p>
        </div>

        <button type="button"
                x-data="{}"
                x-on:click.prevent="$dispatch('open-modal', 'add-siswa-modal')"
                class="btn-add">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Siswa
        </button>
    </div>

    {{-- ── Add Modal ── --}}
    <x-modal name="add-siswa-modal" :show="$errors->any() && ! session('editId')" focusable maxWidth="2xl">
        <div class="modal-inner">
            <div class="modal-header">
                <div class="modal-header-text">
                    <div class="modal-eyebrow">Tambah Baru</div>
                    <h2>Tambah Siswa</h2>
                    <p>Isi data siswa baru tanpa meninggalkan halaman.</p>
                </div>
                <button type="button" x-on:click="$dispatch('close-modal', 'add-siswa-modal')" class="modal-close">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-divider"></div>

            <form action="{{ route('siswa.store') }}" method="POST" class="modal-form">
                @csrf
                <div class="form-grid-2">
                    <div class="form-field">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap"/>
                        @error('nama')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-field">
                        <label>NIS</label>
                        <input type="text" name="nis" value="{{ old('nis') }}" placeholder="Nomor Induk Siswa"/>
                        @error('nis')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-field">
                        <label>Kelas</label>
                        <input type="text" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XII RPL 1"/>
                        @error('kelas')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-field">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" value="{{ old('jurusan') }}" placeholder="Contoh: Rekayasa Perangkat Lunak"/>
                        @error('jurusan')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-field">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email siswa"/>
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-field">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Masukkan password"/>
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="button" x-on:click="$dispatch('close-modal', 'add-siswa-modal')" class="btn-cancel">Batal</button>
                    <button type="submit" class="btn-submit">Simpan Data</button>
                </div>
            </form>
        </div>
    </x-modal>

    {{-- ── Alert ── --}}
    @if(session('success'))
        <div class="si-alert">
            <svg viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Table Card ── --}}
    <div class="si-card">

        {{-- Toolbar --}}
        <div class="si-toolbar">
            <div class="si-show-group">
                <span>Tampilkan</span>
                <select>
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                    <option>100</option>
                </select>
                <span>data</span>
            </div>
            <div class="si-search">
                <input type="search" placeholder="Cari siswa..."/>
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18.5a7.5 7.5 0 006.15-3.35z"/>
                </svg>
            </div>
        </div>

        {{-- Table --}}
        <div class="si-table-wrap">
            <table class="si-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" class="si-checkbox"/></th>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th>Kelas</th>
                        <th>WA Ortu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $siswa)
                        <tr>
                            <td><input type="checkbox" class="si-checkbox"/></td>
                            <td><span class="row-num">{{ $loop->iteration }}</span></td>
                            <td><span class="cell-nis">{{ $siswa->nis }}</span></td>
                            <td><span class="cell-name">{{ $siswa->nama }}</span></td>
                            <td>{{ $siswa->user->email ?? '—' }}</td>
                            <td>{{ $siswa->jurusan }}</td>
                            <td>{{ $siswa->kelas }}</td>
                            <td>{{ $siswa->wa_ortu ?? $siswa->no_wa ?? '—' }}</td>
                            <td><span class="badge-aktif">Aktif</span></td>
                            <td>
                                <div class="action-group">
                                    {{-- Edit --}}
                                    <button type="button"
                                            x-data="{}"
                                            x-on:click.prevent="$dispatch('open-modal', 'edit-siswa-modal-{{ $siswa->id }}')"
                                            class="btn-edit">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </button>

                                    {{-- Delete trigger --}}
                                    <button type="button"
                                            x-on:click.prevent="deleteId = {{ $siswa->id }}; $dispatch('open-modal', 'delete-siswa-modal')"
                                            class="btn-del">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- Edit Modal --}}
                        <x-modal name="edit-siswa-modal-{{ $siswa->id }}" :show="$errors->any() && session('editId') == $siswa->id" focusable maxWidth="2xl">
                            <div class="modal-inner">
                                <div class="modal-header">
                                    <div class="modal-header-text">
                                        <div class="modal-eyebrow">Edit Data</div>
                                        <h2>Edit Siswa</h2>
                                        <p>Perbarui data siswa tanpa pindah halaman.</p>
                                    </div>
                                    <button type="button" x-on:click="$dispatch('close-modal', 'edit-siswa-modal-{{ $siswa->id }}')" class="modal-close">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="modal-divider"></div>

                                <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="modal-form">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-grid-2">
                                        <div class="form-field">
                                            <label>Nama Siswa</label>
                                            <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" placeholder="Masukkan nama lengkap"/>
                                            @error('nama')<p class="form-error">{{ $message }}</p>@enderror
                                        </div>
                                        <div class="form-field">
                                            <label>NIS</label>
                                            <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" placeholder="Nomor Induk Siswa"/>
                                            @error('nis')<p class="form-error">{{ $message }}</p>@enderror
                                        </div>
                                    </div>
                                    <div class="form-grid-2">
                                        <div class="form-field">
                                            <label>Kelas</label>
                                            <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" placeholder="Contoh: XII RPL 1"/>
                                            @error('kelas')<p class="form-error">{{ $message }}</p>@enderror
                                        </div>
                                        <div class="form-field">
                                            <label>Jurusan</label>
                                            <input type="text" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" placeholder="Contoh: Rekayasa Perangkat Lunak"/>
                                            @error('jurusan')<p class="form-error">{{ $message }}</p>@enderror
                                        </div>
                                    </div>
                                    <div class="form-grid-2">
                                        <div class="form-field">
                                            <label>Email</label>
                                            <input type="email" name="email" value="{{ old('email', $siswa->user->email ?? '') }}" placeholder="Email siswa"/>
                                            @error('email')<p class="form-error">{{ $message }}</p>@enderror
                                        </div>
                                        <div class="form-field">
                                            <label>Password Baru <span style="color:var(--ink-3);font-weight:300">(Opsional)</span></label>
                                            <input type="password" name="password" placeholder="Biarkan kosong jika tidak ingin ubah"/>
                                            @error('password')<p class="form-error">{{ $message }}</p>@enderror
                                        </div>
                                    </div>
                                    <div class="modal-actions">
                                        <button type="button" x-on:click="$dispatch('close-modal', 'edit-siswa-modal-{{ $siswa->id }}')" class="btn-cancel">Batal</button>
                                        <button type="submit" class="btn-submit">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </x-modal>

                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="si-empty">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                                    </svg>
                                    <p>Belum ada data siswa. Tambahkan siswa baru untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- ── Delete Confirm Modal ── --}}
    <x-modal name="delete-siswa-modal" focusable maxWidth="sm">
        <div class="modal-inner">
            <div style="padding: 28px 28px 24px;">
                <div class="delete-icon-wrap">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h2 style="font-family:'Playfair Display',serif; font-size:20px; font-weight:500; color:var(--ink); margin:0 0 8px; letter-spacing:-0.01em;">Hapus Data Siswa</h2>
                <p style="font-size:13px; color:var(--ink-3); margin:0; line-height:1.6;">Yakin ingin menghapus data siswa ini? Tindakan ini bersifat permanen dan tidak bisa dibatalkan.</p>

                <form :action="deleteUrl()" method="POST" style="margin-top:24px;">
                    @csrf
                    @method('DELETE')
                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="button" x-on:click="$dispatch('close-modal', 'delete-siswa-modal')" class="btn-cancel">Batal</button>
                        <button type="submit" class="btn-submit btn-submit-red">Hapus Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </x-modal>

</div>

@endsection