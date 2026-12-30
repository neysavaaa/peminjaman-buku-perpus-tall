<?php

namespace App\DataTables;

use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReportDataTable
{
    public function ajax(Request $request): JsonResponse
    {
        $query = Loan::query()
            ->select([
                'id',
                'kode',
                'user_id',
                'book_id',
                'tanggal_pinjam',
                'tanggal_kembali',
                'tanggal_dikembalikan',
                'total_denda',
                'status',
                'keterangan',
            ])
            ->with([
                'book:id,title',
                'user:id,name',
            ])
            ->whereIn('status', ['dikembalikan', 'dibatalkan'])
            ->when(
                $request->filled('tanggal_mulai'),
                fn ($query) => $query->whereDate(
                    'tanggal_pinjam',
                    '>=',
                    $request->input('tanggal_mulai')
                )
            )
            ->when(
                $request->filled('tanggal_selesai'),
                fn ($query) => $query->whereDate(
                    'tanggal_pinjam',
                    '<=',
                    $request->input('tanggal_selesai')
                )
            );

        return DataTables::eloquent($query)
            ->addColumn('user_name', function (Loan $loan) {
                return e($loan->user?->name ?? '-');
            })
            ->addColumn('book_title', function (Loan $loan) {
                return e($loan->book?->title ?? '-');
            })
            ->editColumn('tanggal_pinjam', function (Loan $loan) {
                return $loan->tanggal_pinjam
                    ? Carbon::parse($loan->tanggal_pinjam)->format('d M Y')
                    : '-';
            })
            ->editColumn('tanggal_kembali', function (Loan $loan) {
                return $loan->tanggal_kembali
                    ? Carbon::parse($loan->tanggal_kembali)->format('d M Y')
                    : '-';
            })
            ->editColumn('tanggal_dikembalikan', function (Loan $loan) {
                return $loan->tanggal_dikembalikan
                    ? Carbon::parse($loan->tanggal_dikembalikan)->format('d M Y')
                    : '-';
            })
            ->editColumn('total_denda', function (Loan $loan) {
                return $loan->total_denda > 0
                    ? 'Rp '.number_format($loan->total_denda, 0, ',', '.')
                    : '-';
            })
            ->addColumn('status_label', function (Loan $loan) {
                return ucfirst($loan->status);
            })
            ->filterColumn('kode', function ($query, $keyword) {
                $query->where('kode', 'like', "%{$keyword}%");
            })
            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereHas('user', function ($userQuery) use ($keyword) {
                    $userQuery->where('name', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('book_title', function ($query, $keyword) {
                $query->whereHas('book', function ($bookQuery) use ($keyword) {
                    $bookQuery->where('title', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns([])
            ->toJson();
    }
}
