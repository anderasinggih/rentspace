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

    public int $calendarMonth;
    public int $calendarYear;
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
        $now = Carbon::now();
        $this->calendarMonth = (int) $now->month;
        $this->calendarYear = (int) $now->year;
    }

    public function previousMonth(): void
    {
        $d = Carbon::create($this->calendarYear, $this->calendarMonth, 1)->subMonth();
        $this->calendarMonth = (int) $d->month;
        $this->calendarYear = (int) $d->year;
    }

    public function nextMonth(): void
    {
        $d = Carbon::create($this->calendarYear, $this->calendarMonth, 1)->addMonth();
        $this->calendarMonth = (int) $d->month;
        $this->calendarYear = (int) $d->year;
    }

    public function goToday(): void
    {
        $now = Carbon::now();
        $this->calendarMonth = (int) $now->month;
        $this->calendarYear = (int) $now->year;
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
        $monthStart = Carbon::create($this->calendarYear, $this->calendarMonth, 1)->startOfDay();
        $monthEnd = $monthStart->copy()->endOfMonth()->endOfDay();
        $gridStart = $monthStart->copy()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SATURDAY);

        $search = trim((string) $this->search);

        // Only active units appear in the monitoring timeline
        $activeUnits = Unit::query()
            ->where('is_active', true)
            ->with('category')
            ->when($this->filterCategoryId, fn ($q) => $q->where('category_id', $this->filterCategoryId))
            ->when($search !== '', fn ($q) => $q->where('seri', 'like', "%{$search}%"))
            ->orderBy('category_id')
            ->orderBy('seri')
            ->get();

        $activeUnitIdsFilter = Unit::where('is_active', true)
            ->when($this->filterCategoryId, fn ($q) => $q->where('category_id', $this->filterCategoryId))
            ->pluck('id');

        // Rentals overlapping the visible calendar grid, strictly for active units
        $calendarRentals = Rental::query()
            ->with(['units' => fn ($q) => $q->where('is_active', true)])
            ->whereIn('status', ['pending', 'pending_confirmation', 'paid', 'renting', 'completed'])
            ->where('waktu_mulai', '<=', $gridEnd)
            ->where('waktu_selesai', '>=', $gridStart)
            ->whereHas('units', fn ($q) => $q->whereIn('units.id', $activeUnitIdsFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(fn ($sq) => $sq
                    ->where('nama', 'like', "%{$search}%")
                    ->orWhere('booking_code', 'like', "%{$search}%")
                    ->orWhere('no_wa', 'like', "%{$search}%")
                    ->orWhereHas('units', fn ($uq) => $uq->where('seri', 'like', "%{$search}%")));
            })
            ->orderBy('waktu_mulai')
            ->get();

        // Build calendar weeks & map rentals into each day cell
        $calendarDays = [];
        $cursor = $gridStart->copy();
        while ($cursor <= $gridEnd) {
            $dayStart = $cursor->copy()->startOfDay();
            $dayEnd = $cursor->copy()->endOfDay();

            $events = $calendarRentals->filter(function ($r) use ($dayStart, $dayEnd) {
                return $r->waktu_mulai <= $dayEnd && $r->waktu_selesai >= $dayStart;
            })->values();

            $calendarDays[] = [
                'date' => $cursor->copy(),
                'inMonth' => $cursor->month === $this->calendarMonth,
                'isToday' => $cursor->isToday(),
                'events' => $events,
            ];

            $cursor->addDay();
        }

        // Operational lists (also active-unit friendly)
        $activeRentals = Rental::with(['units' => fn ($q) => $q->withTrashed()])
            ->where('status', 'renting')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(fn ($sq) => $sq
                    ->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_wa', 'like', "%{$search}%")
                    ->orWhereHas('units', fn ($uq) => $uq->where('seri', 'like', "%{$search}%")));
            })
            ->orderBy('waktu_selesai')
            ->get();

        $upcomingRentals = Rental::with(['units' => fn ($q) => $q->withTrashed()])
            ->whereIn('status', ['paid', 'pending', 'pending_confirmation'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(fn ($sq) => $sq
                    ->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_wa', 'like', "%{$search}%")
                    ->orWhereHas('units', fn ($uq) => $uq->where('seri', 'like', "%{$search}%")));
            })
            ->orderBy('waktu_mulai')
            ->get();

        $busyUnitIds = Rental::whereIn('status', ['paid', 'renting'])
            ->where('waktu_mulai', '<=', now())
            ->where('waktu_selesai', '>=', now())
            ->with('units:id')
            ->get()
            ->flatMap(fn ($r) => $r->units->pluck('id'))
            ->unique();

        $availableUnits = $activeUnits->whereNotIn('id', $busyUnitIds)->values();

        return view('livewire.admin.monitoring', [
            'monthLabel' => $monthStart->locale('id')->translatedFormat('F Y'),
            'calendarDays' => $calendarDays,
            'activeUnits' => $activeUnits,
            'availableUnits' => $availableUnits,
            'activeRentals' => $activeRentals,
            'upcomingRentals' => $upcomingRentals,
            'categories' => Category::orderBy('name')->get(),
            'endingSoonCount' => $activeRentals->filter(fn ($r) => $r->waktu_selesai->isFuture() && $r->waktu_selesai->lte(now()->addHours(6)))->count(),
            'pendingCount' => $upcomingRentals->whereIn('status', ['pending', 'pending_confirmation'])->count(),
        ])->layout('layouts.admin');
    }
}
