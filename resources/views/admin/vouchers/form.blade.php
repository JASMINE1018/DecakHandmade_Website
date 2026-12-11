@extends('layouts.admin')

@section('title', $voucher->exists ? 'Edit Voucher '.$voucher->code : 'Buat Voucher Promo')
@section('subtitle', 'Voucher hanya berlaku untuk produk harga normal (tidak digabung dengan diskon produk)')

@section('content')
    <div class="max-w-3xl">
        <form method="POST" action="{{ $voucher->exists ? route('admin.vouchers.update', $voucher) : route('admin.vouchers.store') }}"
              class="admin-card space-y-5"
              x-data="{ type: '{{ old('type', $voucher->type ?? 'percent') }}' }">
            @csrf
            @if ($voucher->exists)
                @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Kode voucher</label>
                    <input name="code" value="{{ old('code', $voucher->code) }}" required maxlength="50"
                           placeholder="contoh: DECAK10"
                           class="w-full rounded-lg border border-line px-3 py-2 font-mono text-sm uppercase focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200">
                    <p class="mt-1 text-xs text-muted">Huruf, angka, strip (-), atau underscore (_).</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Nama promo</label>
                    <input name="name" value="{{ old('name', $voucher->name) }}" required maxlength="120"
                           placeholder="contoh: Promo Akhir Tahun"
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200">
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-ink">Deskripsi (opsional)</label>
                    <input name="description" value="{{ old('description', $voucher->description) }}" maxlength="500"
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Tipe potongan</label>
                    <select name="type" x-model="type" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                        <option value="percent">Persentase (%)</option>
                        <option value="fixed">Nominal Tetap (Rp)</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink" x-text="type === 'percent' ? 'Nilai potongan (%)' : 'Nilai potongan (Rp)'"></label>
                    <input name="value" type="number" min="1" :max="type === 'percent' ? 100 : 2000000000"
                           value="{{ old('value', $voucher->value) }}" required
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>

                <div x-show="type === 'percent'" x-cloak>
                    <label class="mb-1 block text-sm font-medium text-ink">Maksimal potongan (Rp, opsional)</label>
                    <input name="max_discount" type="number" min="1" max="2000000000"
                           value="{{ old('max_discount', $voucher->max_discount) }}"
                           :disabled="type !== 'percent'"
                           placeholder="Kosongkan jika tanpa batas"
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Minimal belanja produk normal (Rp)</label>
                    <input name="min_purchase" type="number" min="0" max="2000000000"
                           value="{{ old('min_purchase', $voucher->min_purchase ?? 0) }}"
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Batas kuota total (opsional)</label>
                    <input name="usage_limit" type="number" min="1" max="10000000"
                           value="{{ old('usage_limit', $voucher->usage_limit) }}"
                           placeholder="Kosongkan jika tanpa batas"
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Batas per pelanggan (opsional)</label>
                    <input name="per_customer_limit" type="number" min="1" max="100000"
                           value="{{ old('per_customer_limit', $voucher->per_customer_limit) }}"
                           placeholder="Kosongkan jika tanpa batas"
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Mulai berlaku (opsional)</label>
                    <input name="starts_at" type="datetime-local"
                           value="{{ old('starts_at', $voucher->starts_at?->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-ink">Berakhir pada (opsional)</label>
                    <input name="ends_at" type="datetime-local"
                           value="{{ old('ends_at', $voucher->ends_at?->timezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}"
                           class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>

                <label class="flex items-center gap-2 text-sm text-ink sm:col-span-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $voucher->is_active ?? true)) class="rounded border-line text-brand-600">
                    Voucher aktif
                </label>
            </div>

            <div class="flex justify-end gap-2 border-t border-line pt-4">
                <a href="{{ route('admin.vouchers.index') }}" class="admin-btn-secondary">Kembali</a>
                <button class="admin-btn-primary">Simpan voucher</button>
            </div>
        </form>
    </div>
@endsection
