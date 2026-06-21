<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use App\Models\ExpenseRecord;
use App\Models\IncomeCategory;
use App\Models\IncomeRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FinanceController extends Controller
{
    // ─── Income ─────────────────────────────────────────────────────────────────

    public function income(Request $request)
    {
        $query = IncomeRecord::with('category');

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $records    = $query->latest('date')->paginate(15)->withQueryString();
        $categories = IncomeCategory::orderBy('name')->get();
        $totalIncome = $query->sum('amount');

        return view('admin.finance.income', compact('records', 'categories', 'totalIncome'));
    }

    public function storeIncome(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:income_categories,id'],
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'date'        => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'attachment'  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('finance/income', 'public');
        }

        $validated['created_by'] = auth()->id();

        IncomeRecord::create($validated);

        return redirect()->route('admin.finance.income')
            ->with('success', 'Income record added successfully.');
    }

    public function updateIncome(Request $request, IncomeRecord $incomeRecord)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:income_categories,id'],
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'date'        => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'attachment'  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            if ($incomeRecord->attachment) {
                Storage::disk('public')->delete($incomeRecord->attachment);
            }
            $validated['attachment'] = $request->file('attachment')->store('finance/income', 'public');
        }

        $incomeRecord->update($validated);

        return redirect()->route('admin.finance.income')
            ->with('success', 'Income record updated successfully.');
    }

    public function destroyIncome(IncomeRecord $incomeRecord)
    {
        if ($incomeRecord->attachment) {
            Storage::disk('public')->delete($incomeRecord->attachment);
        }

        $incomeRecord->delete();

        return redirect()->route('admin.finance.income')
            ->with('success', 'Income record deleted successfully.');
    }

    // ─── Expense ─────────────────────────────────────────────────────────────────

    public function expense(Request $request)
    {
        $query = ExpenseRecord::with('category');

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $records        = $query->latest('date')->paginate(15)->withQueryString();
        $categories     = ExpenseCategory::orderBy('name')->get();
        $totalExpense   = $query->sum('amount');

        return view('admin.finance.expense', compact('records', 'categories', 'totalExpense'));
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:expense_categories,id'],
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'date'        => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'attachment'  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('finance/expense', 'public');
        }

        $validated['created_by'] = auth()->id();

        ExpenseRecord::create($validated);

        return redirect()->route('admin.finance.expense')
            ->with('success', 'Expense record added successfully.');
    }

    public function updateExpense(Request $request, ExpenseRecord $expenseRecord)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:expense_categories,id'],
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'date'        => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'attachment'  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            if ($expenseRecord->attachment) {
                Storage::disk('public')->delete($expenseRecord->attachment);
            }
            $validated['attachment'] = $request->file('attachment')->store('finance/expense', 'public');
        }

        $expenseRecord->update($validated);

        return redirect()->route('admin.finance.expense')
            ->with('success', 'Expense record updated successfully.');
    }

    public function destroyExpense(ExpenseRecord $expenseRecord)
    {
        if ($expenseRecord->attachment) {
            Storage::disk('public')->delete($expenseRecord->attachment);
        }

        $expenseRecord->delete();

        return redirect()->route('admin.finance.expense')
            ->with('success', 'Expense record deleted successfully.');
    }

    // ─── Reports ─────────────────────────────────────────────────────────────────

    public function reports(Request $request)
    {
        $dateFrom = $request->date_from;
        $dateTo   = $request->date_to;
        $type     = $request->type; // 'income', 'expense', or null for both

        $incomeQuery  = IncomeRecord::query();
        $expenseQuery = ExpenseRecord::query();

        if ($dateFrom) {
            $incomeQuery->whereDate('date', '>=', $dateFrom);
            $expenseQuery->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $incomeQuery->whereDate('date', '<=', $dateTo);
            $expenseQuery->whereDate('date', '<=', $dateTo);
        }

        $total_income  = $incomeQuery->sum('amount');
        $total_expense = $expenseQuery->sum('amount');
        $net_balance   = $total_income - $total_expense;

        // Group income by month
        $incomeByMonth = $incomeQuery->selectRaw("DATE_FORMAT(date, '%Y-%m') as month, SUM(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Group expense by month
        $expenseByMonth = $expenseQuery->selectRaw("DATE_FORMAT(date, '%Y-%m') as month, SUM(amount) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.finance.reports', compact(
            'total_income',
            'total_expense',
            'net_balance',
            'incomeByMonth',
            'expenseByMonth',
            'dateFrom',
            'dateTo',
            'type'
        ));
    }

    public function reportPdf(Request $request)
    {
        $dateFrom = $request->date_from;
        $dateTo   = $request->date_to;

        $incomeQuery  = IncomeRecord::with('category');
        $expenseQuery = ExpenseRecord::with('category');

        if ($dateFrom) {
            $incomeQuery->whereDate('date', '>=', $dateFrom);
            $expenseQuery->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $incomeQuery->whereDate('date', '<=', $dateTo);
            $expenseQuery->whereDate('date', '<=', $dateTo);
        }

        $incomeRecords  = $incomeQuery->orderBy('date')->get();
        $expenseRecords = $expenseQuery->orderBy('date')->get();
        $total_income   = $incomeRecords->sum('amount');
        $total_expense  = $expenseRecords->sum('amount');
        $net_balance    = $total_income - $total_expense;

        $pdf = Pdf::loadView('admin.finance.report-pdf', compact(
            'incomeRecords',
            'expenseRecords',
            'total_income',
            'total_expense',
            'net_balance',
            'dateFrom',
            'dateTo'
        ));

        $filename = 'finance-report-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }
}
