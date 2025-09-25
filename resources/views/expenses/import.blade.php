<!DOCTYPE html>
<html>
<head>
    <title>Import Expenses</title>
</head>
<body>
    <h1>Import Expenses from CSV</h1>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <form method="POST" action="{{ route('expenses.import') }}" enctype="multipart/form-data">
        @csrf
        <label>Select CSV File:</label>
        <input type="file" name="file" required><br><br>
        <button type="submit">Import</button>
    </form>
    <p>Note: CSV must have headers: amount, category, date, notes</p>
    <h2>Export Expenses</h2>
    <a href="{{ route('expenses.export.csv') }}">Download CSV</a><br>
    <a href="{{ route('expenses.export.excel') }}">Download Excel</a><br>
    <a href="{{ route('expenses.export.pdf') }}">Download PDF</a>
</body>
</html>