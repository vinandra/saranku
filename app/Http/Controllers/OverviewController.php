<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Saran;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OverviewController extends Controller
{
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

    private function getOverviewData(): array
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
            'recentSaran' => $this->getRecentSaran(),
        ];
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
            ->with('user:id,nama')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Saran $saran) => [
                'masked_name' => $this->maskName($saran->user?->nama, $saran->user_id === null),
                'content' => $this->truncateWords($saran->content),
                'initial' => $this->getInitial($saran->user?->nama, $saran->user_id === null),
            ])
            ->all();
    }

    private function maskName(?string $name, bool $isAnonymous = false): string
    {
        if ($isAnonymous) {
            return 'Anonim';
        }

        if ($name === null || trim($name) === '') {
            return 'Anonim';
        }

        return collect(preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn (string $word) => $this->maskWord($word))
            ->implode(' ');
    }

    private function maskWord(string $word): string
    {
        $length = mb_strlen($word);

        if ($length <= 1) {
            return $word;
        }

        if ($length === 2) {
            return mb_substr($word, 0, 1) . '*';
        }

        return mb_substr($word, 0, 1)
            . str_repeat('*', $length - 2)
            . mb_substr($word, -1);
    }

    private function truncateWords(string $text, int $limit = 35): string
    {
        $words = preg_split('/\s+/u', trim(strip_tags($text)), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) <= $limit) {
            return implode(' ', $words);
        }

        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }

    private function getInitial(?string $name, bool $isAnonymous = false): string
    {
        if ($isAnonymous || $name === null || trim($name) === '') {
            return 'A';
        }

        return mb_strtoupper(mb_substr(trim($name), 0, 1));
    }
}
