<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $data['transactions']=Transaction::get();
        $data['var2'] = 'value2';
        // Logic to retrieve and display transactions   

        $transactions = []; // This would typically be fetched from a model or service
        return view('transactions.index',  $data);
    }

    public function create()
    {
    $data['categories'] = Category::get();
       return view('transactions.create', $data);
    }

    public function store(Request $request)
    {
       $transaction = new Transaction();
      $transaction->transaction_number = $request->transaction_number;
      $transaction->category_id = $request->category_id;
      $transaction->amount = $request->amount;
      $transaction->save();
      return redirect('transactions');
    }

    public function edit($id)
    {
        $data['transaction'] = Transaction::findOrFail($id);
        // dd($data, $id);
         $data['categories'] = Category::get();
        return view('transactions.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update($request->all());
        return redirect('transactions');
    }

    
}
