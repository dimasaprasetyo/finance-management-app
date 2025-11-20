<table border="1" cellspacing="0" cellpadding="8">
    <h2>Wallet List</h2>
    <thead>
        <tr>
            <th>Name</th>
            <th>Code</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($wallets as $wallet)
            <tr>
                <td>{{ $wallet->name }}</td>
                <td>{{ $wallet->code }}</td>
                <td>{{ $wallet->description }}</td>
            </tr>
        @endforeach
    </tbody>
</table>