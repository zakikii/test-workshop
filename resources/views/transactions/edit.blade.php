<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>edit transaction</h2>
    <form action="{{ url('transactions/update/'.$transaction->id) }}" method="POST">
        @method('PUT')
        @csrf
        <div>
            <label for="transaction_number">Transaction Number:</label>
            <input type="text" id="transaction_number" name="transaction_number" value="{{ $transaction->transaction_number }}" required>
        </div>
        <div>
            <label for="category_id">Category ID:</label>
            <select name="category_id" id="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $transaction->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="amount">Amount:</label>
            <input type="number" step="0.01" id="amount" name="amount" required value="{{ $transaction->amount }}">
        </div>
        <button type="submit">Submit</button>
    </form>
</body>
</html>