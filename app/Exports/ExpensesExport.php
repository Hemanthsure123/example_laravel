<?php

namespace App\Exports;

use App\Models\Expense;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class ExpensesExport implements FromCollection, WithHeadings
{
    protected $fromDate;
    protected $toDate;
    protected $reportType;

    public function __construct($fromDate = null, $toDate = null, $reportType = 'list')
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->reportType = $reportType;
    }

    public function collection()
    {
        $query = Expense::where('user_id', auth()->id());

        if ($this->fromDate) {
            $query->where('date', '>=', $this->fromDate);
        }
        if ($this->toDate) {
            $query->where('date', '<=', $this->toDate);
        }

        if ($this->reportType === 'monthly') {
            // Group by month and year, sum amounts, group categories
            return $query->select(
                DB::raw("DATE_FORMAT(date, '%Y-%m') as month"),
                DB::raw('GROUP_CONCAT(DISTINCT category) as categories'),
                DB::raw('SUM(amount) as total_amount')
            )->groupBy('month')->get();
        } elseif ($this->reportType === 'yearly') {
            // Group by year, sum amounts, group categories
            return $query->select(
                DB::raw("YEAR(date) as year"),
                DB::raw('GROUP_CONCAT(DISTINCT category) as categories'),
                DB::raw('SUM(amount) as total_amount')
            )->groupBy('year')->get();
        } else {
            // Default: List all filtered expenses
            return $query->get();
        }
    }

    public function headings(): array
    {
        if ($this->reportType === 'monthly') {
            return ['Month', 'Categories', 'Total Amount'];
        } elseif ($this->reportType === 'yearly') {
            return ['Year', 'Categories', 'Total Amount'];
        } else {
            return ['ID', 'Amount', 'Category', 'Date', 'Notes', 'Created At', 'Updated At'];
        }
    }
}