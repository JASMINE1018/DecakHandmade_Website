<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVoucherRequest;
use App\Http\Requests\UpdateVoucherRequest;
use App\Models\Voucher;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoucherController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit,
    ) {}

    public function index(Request $request): View
    {
        $vouchers = Voucher::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(fn ($q) => $q->where('code', 'like', $term)->orWhere('name', 'like', $term));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->string('status')->toString() === 'active'))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.vouchers.index', [
            'vouchers' => $vouchers,
        ]);
    }

    public function create(): View
    {
        return view('admin.vouchers.form', [
            'voucher' => new Voucher(['is_active' => true, 'type' => Voucher::TYPE_PERCENT, 'min_purchase' => 0]),
        ]);
    }

    public function store(StoreVoucherRequest $request): RedirectResponse
    {
        $data = $this->normalizePayload($request->validated());
        $voucher = Voucher::create($data);

        $this->audit->record('voucher.created', $voucher, null, $voucher->only(['code', 'name', 'type', 'value']), $request->user('admin'));

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher '.$voucher->code.' berhasil dibuat.');
    }

    public function edit(Voucher $voucher): View
    {
        return view('admin.vouchers.form', [
            'voucher' => $voucher,
        ]);
    }

    public function update(UpdateVoucherRequest $request, Voucher $voucher): RedirectResponse
    {
        $before = $voucher->only(['code', 'name', 'type', 'value', 'max_discount', 'min_purchase', 'usage_limit', 'is_active']);
        $data = $this->normalizePayload($request->validated());
        $voucher->update($data);

        $this->audit->record('voucher.updated', $voucher, $before, $voucher->only(array_keys($before)), $request->user('admin'));

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher '.$voucher->code.' berhasil diperbarui.');
    }

    public function destroy(Request $request, Voucher $voucher): RedirectResponse
    {
        $this->audit->record('voucher.deleted', $voucher, ['code' => $voucher->code], null, $request->user('admin'));
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher '.$voucher->code.' berhasil dihapus.');
    }

    private function normalizePayload(array $data): array
    {
        return [
            'code' => strtoupper(trim($data['code'])),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'value' => (int) $data['value'],
            'max_discount' => $data['type'] === Voucher::TYPE_PERCENT && ! empty($data['max_discount']) ? (int) $data['max_discount'] : null,
            'min_purchase' => (int) ($data['min_purchase'] ?? 0),
            'usage_limit' => ! empty($data['usage_limit']) ? (int) $data['usage_limit'] : null,
            'per_customer_limit' => ! empty($data['per_customer_limit']) ? (int) $data['per_customer_limit'] : null,
            'starts_at' => ! empty($data['starts_at'])
                ? Carbon::parse($data['starts_at'], 'Asia/Jakarta')->utc()
                : null,
            'ends_at' => ! empty($data['ends_at'])
                ? Carbon::parse($data['ends_at'], 'Asia/Jakarta')->utc()
                : null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ];
    }
}
