<?php

namespace App\Livewire\Admin;

use App\Models\Rental;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Manajemen Pelanggan - Admin')]
class CustomerManager extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 15;
    public $selectedNoWa = null;
    public $vipThreshold = 5; // 5+ orders = VIP

    protected $queryString = ['search'];

    public function mount()
    {
        if (auth()->check() && auth()->user()->role === 'staff') {
            abort(403, 'Akses terbatas: Staff tidak diizinkan mengakses data pelanggan.');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function selectCustomer($no_wa)
    {
        $this->selectedNoWa = $no_wa;
    }

    public function closeDetail()
    {
        $this->selectedNoWa = null;
    }

    public function getTier($ltv)
    {
        return \App\Helpers\CustomerHelper::getTier($ltv);
    }

    public function exportProfilingXlsx()
    {
        if (auth()->check() && auth()->user()->role === 'staff') {
            abort(403);
        }

        $binary = app(\App\Services\ExcelExportService::class)->buildCustomerProfilingXlsx((string) $this->search);
        $filename = 'profiling_pelanggan_' . now()->format('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function render()
    {
        // Query unique customers based on No. WA using REALIZED rentals (matches Dashboard)
        $realizedStatuses = \App\Services\DashboardAnalyticsService::REALIZED_STATUSES;
        $customersQuery = Rental::whereIn('status', $realizedStatuses)
            ->selectRaw('
                no_wa,
                SUBSTRING_INDEX(GROUP_CONCAT(nama ORDER BY id DESC SEPARATOR "|||"), "|||", 1) as nama,
                COUNT(id) as total_orders,
                SUM(grand_total) as ltv,
                MAX(COALESCE(paid_at, created_at)) as last_order
            ')
            ->where(function($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('no_wa', 'like', '%' . $this->search . '%');
            })
            ->groupBy('no_wa')
            ->orderByDesc('ltv');

        $customers = $customersQuery->paginate($this->perPage);

        $customerDetails = null;
        $customerInsights = [];
        if ($this->selectedNoWa) {
            $customerDetails = Rental::with('units.category')
                ->where('no_wa', $this->selectedNoWa)
                ->orderByDesc('created_at')
                ->get();

            $realizedDetails = $customerDetails->whereIn('status', $realizedStatuses);

            // Calculate Behavioral Insights
            $units = [];
            foreach($realizedDetails as $r) {
                foreach($r->units as $u) {
                    $units[$u->seri] = ($units[$u->seri] ?? 0) + 1;
                }
            }
            arsort($units);

            $customerInsights = [
                'fav_unit' => array_key_first($units) ?? '-',
                'member_since' => $customerDetails->last()->created_at,
                'avg_transaction' => $realizedDetails->count() > 0 ? $realizedDetails->avg('grand_total') : 0,
                'total_rentals' => $realizedDetails->count(),
                'last_rental' => $customerDetails->first()->created_at,
                'address' => $customerDetails->first()->alamat ?? '-',
                'sosmed' => $customerDetails->first()->sosial_media ?? '-',
                'email' => $customerDetails->first()->email ?? '-',
                'no_wa' => $customerDetails->first()->no_wa ?? '-',
                'nama' => $customerDetails->first()->nama ?? '-',
            ];
        }

        return view('livewire.admin.customer-manager', [
            'customers' => $customers,
            'customerDetails' => $customerDetails,
            'customerInsights' => $customerInsights
        ])->layout('layouts.admin');
    }
}
