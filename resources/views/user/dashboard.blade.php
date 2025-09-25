<h1>User Dashboard</h1>
<p>Welcome, {{ Auth::user()->name }}! Manage your expenses here.</p>
<!-- Links to create, import, export -->
<a href="{{ route('expenses.create') }}">Add Expense</a>
<a href="{{ route('expenses.importForm') }}">Import CSV</a>
<a href="{{ route('expenses.exportForm') }}">Export</a>
<a href="{{ route('logout') }}">Logout</a>