@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('subtitle', 'Informasi toko yang dipakai pada struk dan laporan')

@section('content')
    @php
        $qrisMode = old('qris_mode', $settings['qris_mode'] ?? 'midtrans');
        $staticQrisUrl = \App\Services\SettingService::staticQrisUrl();
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="admin-card">
            <h2 class="mb-4 text-sm font-semibold text-ink">Identitas toko</h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-ink">Nama toko</label>
                    <input name="store_name" value="{{ old('store_name', $settings['store_name'] ?? 'Decak Handmade') }}" required maxlength="120" class="admin-input">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Telepon toko</label>
                    <input name="store_phone" value="{{ old('store_phone', $settings['store_phone'] ?? '') }}" maxlength="30" class="admin-input">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Prefix nomor pesanan</label>
                    <input name="order_prefix" value="{{ old('order_prefix', $settings['order_prefix'] ?? 'ORD') }}" maxlength="6" class="admin-input uppercase">
                    <p class="mt-1 text-xs text-muted">2–6 karakter alfanumerik.</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-ink">Alamat toko</label>
                    <textarea name="store_address" rows="3" maxlength="500" class="admin-input">{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-ink">Catatan tambahan</label>
                    <textarea name="store_note" rows="2" maxlength="500" class="admin-input">{{ old('store_note', $settings['store_note'] ?? '') }}</textarea>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Ambang stok menipis</label>
                    <input type="number" name="low_stock_threshold" min="0" value="{{ old('low_stock_threshold', $settings['low_stock_threshold'] ?? 3) }}" class="admin-input">
                    <p class="mt-1 text-xs text-muted">Dipakai sebagai nilai default peringatan stok.</p>
                </div>
            </div>
        </div>

        <div class="admin-card" x-data="{ qrisMode: '{{ $qrisMode }}' }">
            <h2 class="mb-1 text-sm font-semibold text-ink">Pembayaran QRIS</h2>
            <p class="mb-4 text-xs text-muted">Tentukan apakah checkout QRIS menggunakan Midtrans atau gambar QRIS statis milik toko.</p>

            <div class="space-y-4">
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition-colors"
                           :class="qrisMode === 'midtrans' ? 'border-brand-500 bg-brand-50/50' : 'border-line bg-white'">
                        <input type="radio" name="qris_mode" value="midtrans" x-model="qrisMode" class="mt-0.5 text-brand-600">
                        <div>
                            <p class="text-sm font-semibold text-ink">Payment Gateway (Midtrans)</p>
                            <p class="text-xs text-muted">QRIS dinamis &amp; verifikasi otomatis. Jika Midtrans gagal, otomatis fallback ke QRIS statis (bila tersedia).</p>
                        </div>
                    </label>

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition-colors"
                           :class="qrisMode === 'static' ? 'border-brand-500 bg-brand-50/50' : 'border-line bg-white'">
                        <input type="radio" name="qris_mode" value="static" x-model="qrisMode" class="mt-0.5 text-brand-600">
                        <div>
                            <p class="text-sm font-semibold text-ink">QRIS Statis (Manual)</p>
                            <p class="text-xs text-muted">Langsung tampilkan gambar QRIS statis toko tanpa memanggil Midtrans; admin konfirmasi lunas manual.</p>
                        </div>
                    </label>
                </div>

                <div x-show="qrisMode === 'static'" x-cloak class="border-t border-line pt-4">
                    <label class="mb-1 block text-sm font-medium text-ink">Gambar QRIS Statis (JPG/PNG/WEBP, maks 2 MB)</label>
                    <input type="file" name="static_qris_image" accept="image/jpeg,image/png,image/webp" class="admin-input">

                    @if ($staticQrisUrl)
                        <div class="mt-3 flex flex-wrap items-center gap-4 rounded-xl border border-line bg-cream/60 p-3">
                            <img src="{{ $staticQrisUrl }}" alt="QRIS Statis Toko" class="h-28 w-28 rounded-lg border border-line bg-white object-contain">
                            <div class="space-y-2">
                                <p class="text-xs font-medium text-ink">QRIS statis saat ini aktif tersimpan.</p>
                                <label class="flex items-center gap-2 text-xs text-danger">
                                    <input type="checkbox" name="remove_static_qris" value="1" class="rounded border-line text-danger">
                                    Hapus gambar QRIS statis
                                </label>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-5 flex justify-end border-t border-line pt-4">
                <button class="admin-btn-primary">Simpan pengaturan</button>
            </div>
        </div>
    </form>
@endsection
