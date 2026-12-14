<?php

namespace App\Http\Controllers\Web\Owner;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends OwnerController
{
    public function __construct(private ReportService $reports)
    {
    }

    public function index(Request $request): View
    {
        $owned = $this->ownedCafeIds($request);

        $data = $request->validate([
            'period' => ['nullable', Rule::in(ReportService::PERIODS)],
            'from' => ['nullable', 'date', 'required_if:period,custom'],
            'to' => ['nullable', 'date', 'required_if:period,custom', 'after_or_equal:from'],
            'cafe_id' => ['nullable', 'integer', Rule::in($owned)],
        ]);

        $period = $data['period'] ?? 'month';
        [$from, $to, $label] = $this->reports->resolvePeriod($period, $data['from'] ?? null, $data['to'] ?? null);

        $cafeId = isset($data['cafe_id']) ? (int) $data['cafe_id'] : null;
        $report = $this->reports->build($request->user(), $from, $to, $cafeId);

        return view('owner.reports.index', [
            'report' => $report,
            'period' => $period,
            'periodLabel' => $label,
            'cafeId' => $cafeId,
            'cafes' => $this->ownedCafes($request),
            'inputFrom' => $data['from'] ?? $from->toDateString(),
            'inputTo' => $data['to'] ?? $to->toDateString(),
        ]);
    }
}
