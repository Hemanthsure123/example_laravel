<!DOCTYPE html>
<html>
<head>
    <title>Export Expenses</title>
</head>
<body>
    <h1>Export Expenses or Reports</h1>
    <form method="POST" action="{{ route('expenses.export') }}">
        @csrf  <!-- Security token -->
        
        <label>Report Type:</label>
        <select name="report_type" required>
            <option value="list">Full List (Filtered by Dates)</option>
            <option value="monthly">Monthly Summary Report</option>
            <option value="yearly">Yearly Summary Report</option>
        </select><br><br>
        
        <label>From Date (optional):</label>
        <input type="date" name="from_date"><br><br>
        
        <label>To Date (optional):</label>
        <input type="date" name="to_date"><br><br>
        
        <label>Format:</label>
        <select name="format" required>
            <option value="csv">CSV</option>
            <option value="excel">Excel</option>
            <option value="pdf">PDF</option>
        </select><br><br>
        
        <button type="submit">Export</button>
    </form>
    <p>Notes: For monthly/yearly, dates filter the range. If no dates, exports all.</p>
</body>
</html>