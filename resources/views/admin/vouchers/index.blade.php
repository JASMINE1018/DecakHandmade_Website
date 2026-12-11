@extends('layouts.admin')

@section('title', 'Voucher Promo')
@section('subtitle', 'Kelola kode voucher dan diskon promosi toko')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-brand-500">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama voucher"
                       class="w-64 rounded-full border border-brand-300 bg-white py-2 pl-9 pr-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200">
            </div>
            <select name="status" class="rounded-lg border border-brand-300 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
            <button class="admin-btn-secondary">Terapkan</button>
        </form>

        <a href="{{ route('admin.vouchers.create') }}" class="admin-btn-primary">
            <x-icon name="plus" class="h-4 w-4" />
            Buat voucher
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-line bg-white">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama promo</th>
                        <th>Potongan</th>
                        <th>Min. belanja</th>
                        <th>Pemakaian</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vouchers as $voucher)
                        <tr>
                            <td class="font-mono font-semibold text-brand-700">{{ $voucher->code }}</td>
                            <td>
                                <p class="font-medium text-ink">{{ $voucher->name }}</p>
                                @if ($voucher->description)
                                    <p class="text-xs text-muted">{{ $voucher->description }}</p>
                                @endif
                            </td>
                            <td class="text-slate-700 font-medium">{{ $voucher->formattedValue() }}</td>
                            <td class="text-slate-600">{{ $voucher->min_purchase > 0 ? rupiah($voucher->min_purchase) : 'Tanpa min.' }}</td>
                            <td class="text-slate-600">
                                {{ $voucher->used_count }}{{ $voucher->usage_limit ? ' / '.$voucher->usage_limit : ' / ∞' }}
                                @if ($voucher->per_customer_limit)
                                    <span class="block text-xs text-muted">Maks {{ $voucher->per_customer_limit }}/pelanggan</span>
                                @endif
                            </td>
                            <td class="text-xs text-slate-600">
                                @if ($voucher->starts_at || $voucher->ends_at)
                                    <span>{{ $voucher->starts_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? 'Sekarang' }}</span>
                                    <span class="block text-muted">s.d. {{ $voucher->ends_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? 'Selamanya' }}</span>
                                @else
                                    <span>Selamanya</span>
                                @endif
                            </td>
                            <td>
                                @if ($voucher->isCurrentlyValid())
                                    <span class="admin-badge admin-badge-success">Aktif</span>
                                @elseif ($voucher->is_active)
                                    <span class="admin-badge bg-amber-100 text-amber-800">Terjadwal / Habis</span>
                                @else
                                    <span class="admin-badge bg-slate-100 text-slate-600">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.vouchers.edit', $voucher) }}"
                                       class="admin-icon-btn admin-icon-btn-neutral"
                                       title="Edit voucher {{ $voucher->code }}">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-icon-btn admin-icon-btn-danger" title="Hapus voucher {{ $voucher->code }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-muted">Belum ada voucher promo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-line px-5 py-3">
            {{ $vouchers->links() }}
        </div>
    </div>
@endsection
