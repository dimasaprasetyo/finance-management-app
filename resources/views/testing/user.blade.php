<table border="1" cellspacing="0" cellpadding="8">
    <h2>User List</h2>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone Number</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->userInformation->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->userInformation->phone_number }}</td>
            </tr>
        @endforeach
    </tbody>
</table>