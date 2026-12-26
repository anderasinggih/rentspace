<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Rental;
use App\Models\Unit;
use App\Services\TransactionService;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Monitoring - Admin')]
class Monitoring extends Component
{
    use \App\Traits\LogsStaffActivity;

    public string $startDate;
    public int $daysCount = 14; // 7, 14, or 30
    public $filterCategoryId = '';
    public $search = '';
    public $selectedRentalId = null;

    // Completion / Denda Modal
    public $completingTrxId = null;
    public $dendaAmount = 0;
    public $dendaKerusakanAmount = 0;
    public $catatanKerusakan = '';
    public $dendaMethod = 'cash';
    public $lateDurationText = '';
    public $isOverdue = false;

    public function mount(): void
    {
        $this->startDate = Carbon::today()->format('Y-m-d');
    }

    public function setDaysCount(int $days): void
    {
        $this->daysCount = in_array($days, [7, 14, 30], true) ? $days : 14;
    }

    public function shiftRange(int $direction): void
    {
        $step = $this->daysCount * $direction;
        $this->startDate = Carbon::parse($this->startDate)->addDays($step)->format('Y-m-d');
    }

    public function goToday(): void
    {
        $this->startDate = Carbon::today()->format('Y-m-d');
    }

    public function selectRental($id): void
    {
        $this->selectedRentalId = $id;
        $this->dispatch('open-rental-modal');
    }

    public function closeDetail(): void
    {
        $this->selectedRentalId = null;
    }

    public function getSelectedRentalProperty(): ?Rental
    {
        if (!$this->selectedRentalId) {
            return null;
        }

        return Rental::with(['units' => fn ($q) => $q->withTrashed()])->find($this->selectedRentalId);
    }

    public function markAsPaid($id): void
    {
        if (!in_array(auth()->user()->role, ['admin', 'staff'])) {
            return;
        }

        $rental = Rental::findOrFail($id);
        if (in_array($rental->status, ['pending', 'pending_confirmation'])) {
            $rental->update(['status' => 'paid', 'paid_at' => now()]);
            app(TransactionService::class)->awardAffiliateCommission($rental);
            $label = $rental->nama ? "{$rental->nama} ({$rental->booking_code})" : $rental->booking_code;
            $this->logActivity('mark_as_paid', $rental, "Memvalidasi pembayaran transaksi {$label} via Monitoring");
            session()->flash('message', 'Pembayaran berhasil divalidasi.');
        }
    }

    public function handover($id): void
    {
        if (!in_array(auth()->user()->role, ['admin', 'staff'])) {
            return;
        }

        $rental = Rental::findOrFail($id);
        if ($rental->status === 'paid') {
            $rental->update(['status' => 'renting', 'handed_over_at' => now()]);
            $label = $rental->nama ? "{$rental->nama} ({$rental->booking_code})" : $rental->booking_code;
            $this->logActivity('handover_unit', $rental, "Validasi ambil unit untuk transaksi {$label}");
            session()->flash('message', 'Unit berhasil divalidasi ambil.');
        }
    }

    public function cancel($id): void
    {
        if (!in_array(auth()->user()->role, ['admin', 'staff'])) {
            return;
        }

        $rental = Rental::findOrFail($id);
        if (in_array($rental->status, ['pending', 'paid', 'pending_confirmation'])) {
            $rental->update(['status' => 'cancelled']);
            $label = $rental->nama ? "{$rental->nama} ({$rental->booking_code})" : $rental->booking_code;
            $this->logActivity('cancel_transaction', $rental, "Membatalkan transaksi {$label} via Monitoring");
            session()->flash('message', 'Pesanan berhasil dibatalkan.');
        }
    }

    public function openDendaModal($id): void
    {
        if (!in_array(auth()->user()->role, ['admin', 'staff'])) {
            return;
        }

        $trx = Rental::findOrFail($id);
        $this->completingTrxId = $id;
        $this->dendaAmount = 0;
        $this->dendaKerusakanAmount = 0;
        $this->catatanKerusakan = '';
        $this->dendaMethod = 'cash';

        $end = Carbon::parse($trx->waktu_selesai);
        $this->isOverdue = $end->isPast();
        $diff = now()->diff($end);

        $parts = [];
        if ($diff->d > 0) $parts[] = $diff->d . 'h';
        if ($diff->h > 0) $parts[] = $diff->h . 'j';
        if ($diff->i > 0) $parts[] = $diff->i . 'm';
        $this->lateDurationText = !empty($parts) ? implode(' ', $parts) : '0m';
    }

    public function closeDendaModal(): void
    {
        $this->completingTrxId = null;
    }

    public function confirmDenda(): void
    {
        if (!in_array(auth()->user()->role, ['admin', 'staff'])) {
            return;
        }

        $this->validate([
            'dendaAmount' => 'required|numeric|min:0',
            'dendaKerusakanAmount' => 'required|numeric|min:0',
            'dendaMethod' => 'required|in:cash,qris',
        ]);

        if ($this->completingTrxId) {
            $rental = Rental::findOrFail($this->completingTrxId);
            if ($rental->status === 'renting') {
                $totalDenda = (int) $this->dendaAmount + (int) $this->dendaKerusakanAmount;
                $rental->update([
                    'status' => 'completed',
                    'denda' => (int) $this->dendaAmount,
                    'denda_kerusakan' => (int) $this->dendaKerusakanAmount,
                    'catatan_kerusakan' => $this->catatanKerusakan,
                    'grand_total' => $rental->grand_total + $totalDenda,
                    'denda_payment_method' => $totalDenda > 0 ? $this->dendaMethod : null,
                    'completed_at' => now(),
                ]);
                app(TransactionService::class)->awardAffiliateCommission($rental);
                $label = $rental->nama ? "{$rental->nama} ({$rental->booking_code})" : $rental->booking_code;
                $this->logActivity('complete_rental', $rental, "Menyelesaikan sewa {$label} via Monitoring");
                session()->flash('message', 'Pengembalian unit selesai.');
            }
        }

        $this->closeDendaModal();
    }

    public function finishWithoutDenda($id): void
    {
        if (!in_array(auth()->user()->role, ['admin', 'staff'])) {
            return;
        }

        $rental = Rental::findOrFail($id);
        if ($rental->status === 'renting') {
            $rental->update([
                'status' => 'completed',
                'denda' => 0,
                'denda_payment_method' => null,
                'completed_at' => now(),
            ]);
            app(TransactionService::class)->awardAffiliateCommission($rental);
            $label = $rental->nama ? "{$rental->nama} ({$rental->booking_code})" : $rental->booking_code;
            $this->logActivity('complete_rental', $rental, "Menyelesaikan sewa {$label} tanpa denda via Monitoring");
            session()->flash('message', 'Pengembalian unit selesai.');
        }
    }

    public function render()
    {
        $rangeStart = Carbon::parse($this->startDate)->startOfDay();
        $rangeEnd = $rangeStart->copy()->addDays($this->daysCount - 1)->endOfDay();

        $dates = [];
        for ($i = 0; $i < $this->daysCount; $i++) {
            $dates[] = $rangeStart->copy()->addDays($i);
        }

        $search = trim((string) $this->search);

        // Strictly active units only for the horizontal box timeline
        $activeUnits = Unit::query()
            ->where('is_active', true)
            ->with([
                'category',
                'rentals' => function ($q) use ($rangeStart, $rangeEnd, $search) {
                    $q->whereIn('status', ['pending', 'pending_confirmation', 'paid', 'renting', 'completed'])
                        ->where('waktu_mulai', '<=', $rangeEnd)
                        ->where('waktu_selesai', '>=', $rangeStart)
                        ->when($search !== '', fn ($sq) => $sq->where(fn ($qq) => $qq
                            ->where('nama', 'like', "%{$search}%")
                            ->orWhere('booking_code', 'like', "%{$search}%")
                            ->orWhere('no_wa', 'like', "%{$search}%")))
                        ->orderBy('waktu_mulai');
                },
            ])
            ->when($this->filterCategoryId, fn ($q) => $q->where('category_id', $this->filterCategoryId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(fn ($sq) => $sq
                    ->where('seri', 'like', "%{$search}%")
                    ->orWhereHas('rentals', fn ($rq) => $rq
                        ->where('nama', 'like', "%{$search}%")
                        ->orWhere('booking_code', 'like', "%{$search}%")
                        ->orWhere('no_wa', 'like', "%{$search}%")));
            })
            ->orderBy('category_id')
            ->orderBy('seri')
            ->get();

        // Pre-map each unit x day cell cleanly (clear, zero ambiguous overlap)
        $timelineMatrix = [];
        foreach ($activeUnits as $unit) {
            $cells = [];
            foreach ($dates as $day) {
                $dayStart = $day->copy()->startOfDay();
                $dayEnd = $day->copy()->endOfDay();

                $matches = $unit->rentals->filter(function ($r) use ($dayStart, $dayEnd) {
                    return $r->waktu_mulai <= $dayEnd && $r->waktu_selesai >= $dayStart;
                })->values();

                // Pick highest-priority rental to color the box clearly
                $priority = [
                    'renting' => 1,
                    'paid' => 2,
                    'pending_confirmation' => 3,
                    'pending' => 4,
                    'completed' => 5,
                ];
                $primary = $matches->sortBy(fn ($r) => $priority[$r->status] ?? 9)->first();

                $cells[$day->format('Y-m-d')] = [
                    'primary' => $primary,
                    'extraCount' => max(0, $matches->count() - 1),
                    'all' => $matches,
                ];
            }
            $timelineMatrix[$unit->id] = $cells;
        }

        // Operational lists
        $activeRentals = Rental::with(['units' => fn ($q) => $q->withTrashed()])
            ->where('status', 'renting')
            ->when($search !== '', fn ($q) => $q->where(fn ($sq) => $sq
                ->where('nama', 'like', "%{$search}%")
                ->orWhere('no_wa', 'like', "%{$search}%")
                ->orWhereHas('units', fn ($uq) => $uq->where('seri', 'like', "%{$search}%"))))
            ->orderBy('waktu_selesai')
            ->get();

        $upcomingRentals = Rental::with(['units' => fn ($q) => $q->withTrashed()])
            ->whereIn('status', ['paid', 'pending', 'pending_confirmation'])
            ->when($search !== '', fn ($q) => $q->where(fn ($sq) => $sq
                ->where('nama', 'like', "%{$search}%")
                ->orWhere('no_wa', 'like', "%{$search}%")
                ->orWhereHas('units', fn ($uq) => $uq->where('seri', 'like', "%{$search}%"))))
            ->orderBy('waktu_mulai')
            ->get();

        $busyUnitIds = Rental::whereIn('status', ['paid', 'renting'])
            ->where('waktu_mulai', '<=', now())
            ->where('waktu_selesai', '>=', now())
            ->with('units:id')
            ->get()
            ->flatMap(fn ($r) => $r->units->pluck('id'))
            ->unique();

        $availableUnits = Unit::where('is_active', true)
            ->with('category')
            ->when($this->filterCategoryId, fn ($q) => $q->where('category_id', $this->filterCategoryId))
            ->whereNotIn('id', $busyUnitIds)
            ->orderBy('category_id')
            ->orderBy('seri')
            ->get();

        $totalActiveCount = Unit::where('is_active', true)
            ->when($this->filterCategoryId, fn ($q) => $q->where('category_id', $this->filterCategoryId))
            ->count();

        return view('livewire.admin.monitoring', [
            'rangeStart' => $rangeStart,
            'rangeEnd' => $rangeEnd,
            'rangeLabel' => $rangeStart->format('d M') . ' – ' . $rangeEnd->format('d M Y'),
            'dates' => $dates,
            'activeUnits' => $activeUnits,
            'availableUnits' => $availableUnits,
            'totalActiveCount' => $totalActiveCount,
            'activeRentals' => $activeRentals,
            'upcomingRentals' => $upcomingRentals,
            'categories' => Category::orderBy('name')->get(),
            'endingSoonCount' => $activeRentals->filter(fn ($r) => $r->waktu_selesai->isFuture() && $r->waktu_selesai->lte(now()->addHours(6)))->count(),
            'pendingCount' => $upcomingRentals->whereIn('status', ['pending', 'pending_confirmation'])->count(),
        ])->layout('layouts.admin');
    }
}
