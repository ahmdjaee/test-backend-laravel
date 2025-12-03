<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('marketing')->get();

        return response()->json([
            'success' => true,
            'data' => $transactions,
        ]);
    }

    public function calculateCommision()
    {
        $data = DB::table(DB::raw("(
                SELECT 
                    users.name AS marketing,
                    DATE_FORMAT(transactions.date, '%M') AS bulan,
                    SUM(transactions.total_balance) AS omzet
                FROM transactions
                JOIN users ON users.id = transactions.marketing_id
                GROUP BY users.id, DATE_FORMAT(transactions.date, '%M')
            ) AS t"))
            ->select(
                't.marketing',
                't.bulan',
                't.omzet',
                DB::raw("
                    CASE 
                        WHEN t.omzet < 100000000 THEN 0
                        WHEN t.omzet < 200000000 THEN 2.5
                        WHEN t.omzet < 500000000 THEN 5
                        ELSE 10
                    END AS komisi_persen
                "),
                DB::raw("
                    t.omzet * (
                        CASE 
                            WHEN t.omzet < 100000000 THEN 0
                            WHEN t.omzet < 200000000 THEN 2.5
                            WHEN t.omzet < 500000000 THEN 5
                            ELSE 10
                        END
                    ) / 100 AS komisi_nominal
                ")
            )
            ->orderBy('t.bulan')
            ->orderBy('t.marketing')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);

    }
}
