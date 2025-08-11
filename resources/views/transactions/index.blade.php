<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Transactions</h2>
<h3>{{$var2}}</h3>
<a href="{{ url('transactions/create') }}">Create New Transaction</a>
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>TRX Number</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $transaction)
        <tr>
            <td>{{ $transaction->id }}</td>
            <td>{{ $transaction->transaction_number }}</td>
            <td>{{ $transaction->category->name }}</td>
            <td>{{ $transaction->amount }}</td>
            <td>
               
                <a href="{{ url('transactions/edit/'.$transaction->id) }}">Edit</a>
                <form action="{{ url('transactions/delete/'.$transaction->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this transaction?')">Delete</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>