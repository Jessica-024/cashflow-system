<?php

namespace App\Http\Controllers;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use thiagoalessio\TesseractOCR\TesseractOCR;
class TransactionController extends Controller
{

public function view (Request $request){

        $query = Transaction::where('user_id', Auth::id());

    // ✅ DAY FILTER
    if ($request->date) {
        $query->whereDate('created_at', $request->date);
    }

    // ✅ MONTH FILTER
    elseif ($request->month) {
        $year = substr($request->month, 0, 4);
        $month = substr($request->month, 5, 2);

        $query->whereYear('created_at', $year)
              ->whereMonth('created_at', $month);
    }


    // ✅ IMPORTANT: MUST DEFINE HERE
    $trans = $query->get();

    $total = $query->sum('amount');

    return view('viewtrans', compact('trans', 'total'));

}

public function generateReport(Request $request){

        $query = Transaction::where('user_id', Auth::id());

    // ✅ DAY FILTER
    if ($request->date) {
        $query->whereDate('created_at', $request->date);
    }

    // ✅ MONTH FILTER
    elseif ($request->month) {
        $year = substr($request->month, 0, 4);
        $month = substr($request->month, 5, 2);

        $query->whereYear('created_at', $year)
              ->whereMonth('created_at', $month);
    }


    // ✅ IMPORTANT: MUST DEFINE HERE
    $trans = $query->get();

    $total = $query->sum('amount');

$pdf = \PDF::loadView('viewtrans', compact('trans','total'));

return $pdf->download('transactions.pdf');


}
private function generateInsights($transactions, $budget)
{
    $insights = [];

    $total = $transactions->sum('amount');

    $expense = $transactions->where('type', 'expense');

    // 1. Budget
    if ($budget) {
        $percent = ($total / $budget) * 100;

        if ($percent >= 100) {
            $insights[] = "⚠️ You exceeded your budget!";
        } elseif ($percent >= 80) {
            $insights[] = "⚠️ You are close to your budget (" . round($percent) . "%)";
        } else {
            $insights[] = "✅ You are within budget (" . round($percent) . "%)";
        }
    }

    // 2. Top category
$top = $transactions
    ->groupBy('type')   // 因为 type = toy/food
    ->map(fn($g) => $g->sum('amount'))
    ->sortDesc()
    ->keys()
    ->first();
    if ($top) {
        $insights[] = "🛍️ Top spending category: $top";
    }

    // 3. Big transactions
    $big = $expense->where('amount', '>', 100)->count();

    if ($big > 0) {
        $insights[] = "⚠️ You have $big big transactions (> RM100)";
    }

    return $insights;
}    public function summary(Request $request)
    {
        // 🟢 default = current month
        $monthInput = $request->month ?? now()->format('Y-m');

        // 🔥 split year-month safely
        [$year, $month] = explode('-', $monthInput);

        $query = Transaction::where('user_id', Auth::id());

        // =========================
        // 📊 CHART DATA (grouped)
        // =========================
        $chartData = (clone $query)
            ->select('type', DB::raw('SUM(amount) as total'))
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->groupBy('type')
            ->get();

        $types = $chartData->pluck('type');
        $amounts = $chartData->pluck('total');

        // =========================
        // 📋 TABLE DATA (ALL FILTERED)
        // =========================
        $trans = (clone $query)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->get();

        // =========================
        // 💰 TOTAL
        // =========================
        $total = (clone $query)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->sum('amount');

    $totalExpense = Transaction::where('user_id', Auth::id())
    ->whereRaw('LOWER(type) = ?', ['expense'])
    ->whereYear('created_at', $year)
    ->whereMonth('created_at', $month)
    ->sum('amount');

        $user = Auth::user();

            $exceeded = false;
        $insights = $this->generateInsights($trans, $user->budget_limit ?? null);

        if ($user->budget_limit && $total > $user->budget_limit) {
            $exceeded = true;
}


        return view('summary', compact(
            'types',
            'amounts',
            'trans',
            'insights',
            'total',
            'monthInput',
            'exceeded'
            ));
    }
   public function store(Request $request)
    {
   Transaction::create([
    'type' => $request->type,
    'amount' => $request->amount,
    'description' => $request->description,
    'user_id' => Auth::id(), // ⭐关键
]);

        return redirect('/summary');
    }


public function Add()
{    if (!Auth::check()) {
        return redirect('/login');
    }
    $trans = Transaction::where('user_id', Auth::id())->get();

    return view('trans', compact('trans'));


}

 public function scanReceipt(Request $request)
    {
        $request->validate([
            'receipt' => 'required|image'
        ]);

        $file = $request->file('receipt');
        $path = $file->getRealPath();

        // 🧠 OCR
$text = (new TesseractOCR($file->getRealPath()))
    ->executable('C:\Program Files\Tesseract-OCR\tesseract.exe') // ⭐必须
    ->run();
        // 🔍 debug 看 OCR 结果
        // dd($text);

        // 💰 抓金额
  preg_match('/total.*?(\d+\.\d{2})/i', $text, $totalMatch);

if (!empty($totalMatch[1])) {
    $amount = $totalMatch[1];
} else {
    preg_match_all('/\d+\.\d{2}/', $text, $matches);
    $amount = !empty($matches[0]) ? max($matches[0]) : 0;
}

        // 🏪 抓商家
        $lines = explode("\n", trim($text));
        $merchant = $lines[0] ?? 'Unknown';

        Transaction::create([
            'type' => 'expense',
            'amount' => (float) $amount,
            'description' => $merchant,
            'user_id' => Auth::id(),
        ]);

        return redirect('/viewtrans')->with('success', 'Receipt scanned!');
    }
}

