<?php

namespace App\DataTables;

use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LoanDataTable
{
    public function ajax(Request $request): JsonResponse
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 401);

        $isStaff = in_array($user->role, ['admin', 'petugas'], true);

        $query = Loan::query()
            ->select([
                'id',
                'kode',
                'user_id',
                'book_id',
                'petugas_id',
                'tanggal_pinjam',
                'tanggal_kembali',
                'tanggal_dikembalikan',
                'total_denda',
                'status',
            ])
            ->with([
                'book:id,title',
                'user:id,name',
                'petugas:id,name',
            ])
            // Member hanya boleh mengambil peminjamannya sendiri.
            ->when(
                ! $isStaff,
                fn ($query) => $query->where('user_id', $user->id)
            )
            // Filter status jika dikirim dari frontend.
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where(
                    'status',
                    $request->input('status')
                )
            );

        return DataTables::eloquent($query)

            ->addColumn('user_name', function (Loan $loan) {
                return e($loan->user->name ?? '-');
            })

            ->addColumn('book_title', function (Loan $loan) {
                return e($loan->book->title ?? '-');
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

            ->addColumn('status_badge', function (Loan $loan) {
                $class = match ($loan->status) {
                    'menunggu' => 'bg-yellow-100 text-yellow-800',
                    'dipinjam' => 'bg-blue-100 text-blue-800',
                    'dikembalikan' => 'bg-green-100 text-green-800',
                    default => 'bg-zinc-100 text-zinc-700',
                };

                return '<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium '.$class.'">'
                    .e(ucfirst($loan->status))
                    .'</span>';
            })

            ->addColumn('action', function (Loan $loan) use ($isStaff) {
                $id = (int) $loan->id;

                $buttons = '
                    <button
                        type="button"
                        data-loan-action="showDetail"
                        data-loan-id="'.$id.'"
                        class="text-blue-600 hover:underline">
                        Detail
                    </button>
                ';

                if ($isStaff && $loan->status === 'menunggu') {
                    $buttons .= '
                        <button
                            type="button"
                            data-loan-action="approve"
                            data-loan-id="'.$id.'"
                            class="ml-2 text-green-600 hover:underline">
                            Setujui
                        </button>

                        <button
                            type="button"
                            data-loan-action="reject"
                            data-loan-id="'.$id.'"
                            class="ml-2 text-red-600 hover:underline">
                            Tolak
                        </button>
                    ';
                }

                if ($isStaff && $loan->status === 'dipinjam') {
                    $buttons .= '
                        <button
                            type="button"
                            data-loan-action="confirmReturn"
                            data-loan-id="'.$id.'"
                            class="ml-2 text-green-600 hover:underline">
                            Kembalikan
                        </button>
                    ';
                }

                if (! $isStaff && $loan->status === 'menunggu') {
                    $buttons .= '
                        <button
                            type="button"
                            data-loan-action="cancel"
                            data-loan-id="'.$id.'"
                            class="ml-2 text-red-600 hover:underline">
                            Batalkan
                        </button>
                    ';
                }

                return $buttons;
            })

            ->filterColumn('book_title', function ($query, $keyword) {
                $query->whereHas('book', function ($bookQuery) use ($keyword) {
                    $bookQuery->where('title', 'like', "%{$keyword}%");
                });
            })

            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereHas('user', function ($userQuery) use ($keyword) {
                    $userQuery->where('name', 'like', "%{$keyword}%");
                });
            })

            ->rawColumns(['status_badge', 'action'])
            ->toJson();
    }
}
