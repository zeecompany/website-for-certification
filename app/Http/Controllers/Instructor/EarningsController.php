<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class EarningsController extends Controller
{
    /**
     * Earnings overview: every paid payment for the instructor's own
     * courses (real records only — no simulated revenue).
     */
    public function index(Request $request): View
    {
        $courseIds = $request->user()->coursesTaught()->pluck('id');

        $query = Payment::whereIn('course_id', $courseIds)
            ->with('course')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $payments = $query->paginate(15)->withQueryString();

        $totals = [
            'paid' => (float) Payment::whereIn('course_id', $courseIds)->where('status', Payment::STATUS_PAID)->sum('amount'),
            'pending' => (float) Payment::whereIn('course_id', $courseIds)->where('status', Payment::STATUS_PENDING)->sum('amount'),
            'refunded' => (float) Payment::whereIn('course_id', $courseIds)->where('status', Payment::STATUS_REFUNDED)->sum('amount'),
        ];

        return view('instructor.earnings.index', compact('payments', 'totals'));
    }

    /** CSV export of the instructor's own payment records. */
    public function export(Request $request)
    {
        $courseIds = $request->user()->coursesTaught()->pluck('id');

        $payments = Payment::whereIn('course_id', $courseIds)
            ->with('course')
            ->orderByDesc('id')
            ->get();

        $callback = function () use ($payments) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Invoice', 'Course', 'Payer', 'Email', 'Amount', 'Currency', 'Method', 'Status', 'Paid at']);

            foreach ($payments as $p) {
                fputcsv($out, [
                    $p->invoice_number,
                    $p->course?->title,
                    $p->payer_name,
                    $p->payer_email,
                    $p->amount,
                    $p->currency,
                    $p->method,
                    $p->status,
                    (string) $p->paid_at,
                ]);
            }

            fclose($out);
        };

        return Response::streamDownload($callback, 'wazifiq-earnings-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}