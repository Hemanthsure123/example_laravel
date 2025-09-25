<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\ExpensesImport;
use App\Exports\ExpensesExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Expense;

class ExpenseController extends Controller
{
    // Show the form for single expense creation
    public function create()
    {
        return view('expenses.create');  // We'll create this view later
    }

    // Store a single expense
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'category' => 'required|string',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        $data = $request->all();
        $data['user_id'] = Auth::id();
        Expense::create($request->all());

        return redirect()->back()->with('success', 'Expense added successfully!');
    }

    // Show the import form
    public function importForm()
    {
        return view('expenses.import');  // We'll create this view later
    }

    // Handle CSV import
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt',  // Only allow CSV files
        ]);

        Excel::import(new ExpensesImport, $request->file('file'));

        return redirect()->back()->with('success', 'Expenses imported successfully!');
    }

    // Export to CSV
public function exportCsv()
{
    return Excel::download(new ExpensesExport, 'expenses.csv', \Maatwebsite\Excel\Excel::CSV);
}

// Export to Excel (XLSX)
public function exportExcel()
{
    return Excel::download(new ExpensesExport, 'expenses.xlsx', \Maatwebsite\Excel\Excel::XLSX);
}

// Export to PDF
public function exportPdf()
{
    return Excel::download(new ExpensesExport, 'expenses.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
}

// Show the export form
public function exportForm()
{
    return view('expenses.export');  // New view for form, we'll create it
}

// Handle export based on form input
public function export(Request $request)
{
    $fromDate = $request->input('from_date');
    $toDate = $request->input('to_date');
    $reportType = $request->input('report_type', 'list');  // list, monthly, or yearly
    $format = $request->input('format');  // csv, excel, pdf

    $fileName = 'expenses_' . $reportType . '.' . $format;
    $writerType = match ($format) {
        'csv' => \Maatwebsite\Excel\Excel::CSV,
        'excel' => \Maatwebsite\Excel\Excel::XLSX,
        'pdf' => \Maatwebsite\Excel\Excel::DOMPDF,
        default => \Maatwebsite\Excel\Excel::XLSX,
    };

    return Excel::download(new ExpensesExport($fromDate, $toDate, $reportType), $fileName, $writerType);
}
}