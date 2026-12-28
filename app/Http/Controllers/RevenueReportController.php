<?php

namespace App\Http\Controllers;

use App\Services\RevenueReportService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RevenueReportController extends Controller
{
    public function index(Request $request, RevenueReportService $revenueReports): View
    {
        $filters = $request->validate([
            'from_date' => ['nullable', 'date_format:Y-m-d'],
            'to_date' => ['nullable', 'date_format:Y-m-d'],
            'group_by' => ['nullable', Rule::in(['day', 'month'])],
        ]);

        $fromDate = $filters['from_date'] ?? now()->startOfMonth()->toDateString();
        $toDate = $filters['to_date'] ?? today()->toDateString();

        if ($fromDate > $toDate) {
            throw ValidationException::withMessages([
                'to_date' => 'Tanggal akhir harus sama dengan atau sesudah tanggal awal.',
            ]);
        }

        $grouping = $filters['group_by'] ?? 'day';
        $rows = $revenueReports->summarize(
            CarbonImmutable::parse($fromDate)->startOfDay(),
            CarbonImmutable::parse($toDate)->endOfDay(),
            $grouping,
        );
        $total = $rows->sum('total');
        $paymentCount = $rows->sum('payment_count');

        return view('admin.revenue-report', compact(
            'fromDate',
            'grouping',
            'paymentCount',
            'rows',
            'toDate',
            'total',
        ));
    }

    public function export(Request $request, RevenueReportService $revenueReports): StreamedResponse
    {
        $filters = $request->validate([
            'from_date' => ['required', 'date_format:Y-m-d'],
            'to_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:from_date'],
            'group_by' => ['required', Rule::in(['day', 'month'])],
        ]);

        $rows = $revenueReports->summarize(
            CarbonImmutable::parse($filters['from_date'])->startOfDay(),
            CarbonImmutable::parse($filters['to_date'])->endOfDay(),
            $filters['group_by'],
        );
        $fileName = sprintf(
            'laporan-pendapatan-%s-%s-sampai-%s.csv',
            $filters['group_by'] === 'day' ? 'harian' : 'bulanan',
            $filters['from_date'],
            $filters['to_date'],
        );

        return response()->streamDownload(function () use ($rows): void {
            $output = fopen('php://output', 'wb');

            if ($output === false) {
                throw new RuntimeException('Tidak dapat menyiapkan file laporan pendapatan.');
            }

            fwrite($output, "\xEF\xBB\xBF");

            $writeRow = static function (array $fields) use ($output): void {
                if (fputcsv($output, $fields, ';') === false) {
                    throw new RuntimeException('Gagal menulis baris laporan pendapatan.');
                }
            };

            $writeRow(['Periode', 'Jumlah pembayaran lunas', 'Pendapatan (Rp)']);

            foreach ($rows as $row) {
                $writeRow([
                    $row['period'],
                    $row['payment_count'],
                    number_format($row['total'], 2, ',', ''),
                ]);
            }

            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
