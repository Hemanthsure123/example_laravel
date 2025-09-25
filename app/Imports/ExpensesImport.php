<?php

namespace App\Imports;

use App\Models\Expense;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;  // Assumes CSV has headers

class ExpensesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Expense([
            'amount' => $row['amount'],  // CSV column names must match (case-sensitive)
            'category' => $row['category'],
            'date' => $row['date'],  // Expect format like '2023-10-01'
            'notes' => $row['notes'] ?? null,  // Optional
        ]);
    }
}