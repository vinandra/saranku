<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Saran;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OverviewController extends Controller
{
    /** ID user anonim dari UserSeeder */
    private const ANONYMOUS_USER_ID = 12;

    public function user(): View
    {
        return $this->renderOverview('pages.user.dashboard');
    }

    public function staff(): View
    {
        return $this->renderOverview('pages.staff.dashboard');
    }

    public function admin(): View
    {
        return $this->renderOverview('pages.Admin.dashboard');
    }

    private function renderOverview(string $view): View
    {
        return view($view, $this->getOverviewData());
    }

    /**
     * Data ringkasan yang aman ditampilkan di beranda publik.
     */
    public function getPublicOverviewData(): array
    {
        return [
            'stats' => [
                'total' => Saran::count(),
                'baru' => Saran::whereIn('status', ['new', 'read'])->count(),
                'processing' => Saran::where('status', 'processing')->count(),
                'completed' => Saran::where('status', 'completed')->count(),
            ],
            'chartLabels' => $this->getDepartemenChartLabels(),
            'chartValues' => $this->getDepartemenChartValues(),
        ];
    }

    private function getOverviewData(): array
    {
        return array_merge($this->getPublicOverviewData(), [
            'recentSaran' => $this->getRecentSaran(),
        ]);
    }

    private function getDepartemenChartLabels(): array
    {
        return $this->getDepartemenChartRows()->pluck('label')->all();
    }

    private function getDepartemenChartValues(): array
    {
        return $this->getDepartemenChartRows()->pluck('total')->map(fn ($total) => (int) $total)->all();
    }

    private function getDepartemenChartRows()
    {
        $counts = Saran::query()
            ->select('departemen_id', DB::raw('COUNT(*) as total'))
            ->groupBy('departemen_id')
            ->pluck('total', 'departemen_id');

        $departemen = Departemen::query()
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $rows = $departemen->map(fn (Departemen $item) => [
            'label' => $item->nama,
            'total' => (int) ($counts[$item->id] ?? 0),
        ]);

        $unassigned = (int) ($counts[null] ?? 0);
        if ($unassigned > 0) {
            $rows->push([
                'label' => 'Belum terklasifikasi',
                'total' => $unassigned,
            ]);
        }

        if ($rows->isEmpty() && $counts->isNotEmpty()) {
            return collect($counts)->map(fn ($total, $departemenId) => [
                'label' => $departemenId ? "Departemen #{$departemenId}" : 'Belum terklasifikasi',
                'total' => (int) $total,
            ])->values();
        }

        return $rows->values();
    }

    private function getRecentSaran(): array
    {
        return Saran::query()
            ->with(['user.mahasiswa', 'user.pegawai'])
            ->where('user_id', '!=', self::ANONYMOUS_USER_ID)
            ->whereNotNull('user_id')
            ->whereHas('user', function ($query) {
                $query->where(function ($builder) {
                    $builder->whereHas('mahasiswa')
                        ->orWhereHas('pegawai');
                });
            })
            ->latest()
            ->take(5)
            ->get()
            ->map(function (Saran $saran) {
                $isMahasiswa = $saran->user?->mahasiswa !== null;

                return [
                    'title' => $isMahasiswa ? 'Mahasiswa' : 'Pegawai',
                    'content' => $this->truncateWords($saran->content),
                    'initial' => $isMahasiswa ? 'M' : 'P',
                ];
            })
            ->all();
    }

    private function truncateWords(string $text, int $limit = 35): string
    {
        $words = preg_split('/\s+/u', trim(strip_tags($text)), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) <= $limit) {
            return implode(' ', $words);
        }

        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }
}
