<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>
</head>
<body>
    <h1>Add a Single Expense</h1>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <form method="POST" action="{{ route('expenses.store') }}">
        @csrf  <!-- Laravel security token -->
        <label>Amount:</label>
        <input type="number" name="amount" step="0.01" required><br><br>
        
        <label>Category:</label>
        <select name="category" required>
            <option value="Food">Food</option>
            <option value="Rent">Rent</option>
            <option value="Travel">Travel</option>
            <option value="Shopping">Shopping</option>
            <!-- Add more options as needed -->
        </select><br><br>
        
        <label>Date:</label>
        <input type="date" name="date" required><br><br>
        
        <label>Notes:</label>
        <textarea name="notes"></textarea><br><br>
        
        <button type="submit">Add Expense</button>
    </form>
</body>
</html>