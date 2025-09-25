<h1>Manage Users</h1>
<table>
    <tr><th>Name</th><th>Email</th><th>Status</th><th>Action</th></tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->status }}</td>
        <td>
            <form method="POST" action="{{ route('admin.updateStatus', $user->id) }}">
                @csrf
                <select name="status">
                    <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="deactivated" {{ $user->status == 'deactivated' ? 'selected' : '' }}>Deactivated</option>
                </select>
                <button>Update</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>