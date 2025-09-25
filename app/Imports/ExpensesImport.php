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
            'amount' => $row['amount'],
            'category' => $row['category'],
            'date' => $row['date'],
            'notes' => $row['notes'] ?? null,
            'user_id' => auth()->id(),  // Current user
        ]);
    }
}