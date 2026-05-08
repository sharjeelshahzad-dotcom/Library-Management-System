<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowTransaction;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BorrowTransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = BorrowTransaction::with(['book.category', 'member'])
            ->when($request->status === 'issued', fn ($query) => $query->where('status', 'issued'))
            ->when($request->status === 'returned', fn ($query) => $query->where('status', 'returned'))
            ->when($request->status === 'overdue', function ($query) {
                $query->where('status', 'issued')->whereDate('due_date', '<', Carbon::today());
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();
                $query->where(function ($query) use ($term) {
                    $query->whereHas('book', fn ($query) => $query->where('title', 'like', "%{$term}%"))
                        ->orWhereHas('member', fn ($query) => $query->where('name', 'like', "%{$term}%"));
                });
            })
            ->latest('issue_date')
            ->paginate(12)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create', [
            'books' => Book::with('category')->where('quantity_available', '>', 0)->orderBy('title')->get(),
            'members' => Member::active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'member_id' => ['required', 'exists:members,id'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
        ]);

        $member = Member::findOrFail($data['member_id']);

        if ($member->status !== 'active') {
            return back()->withInput()->with('error', 'Only active members can borrow books.');
        }

        DB::transaction(function () use ($data) {
            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();

            if ($book->quantity_available < 1) {
                abort(422, 'Selected book is not available.');
            }

            $book->decrement('quantity_available');

            BorrowTransaction::create([
                'book_id' => $book->id,
                'member_id' => $data['member_id'],
                'issued_by' => auth()->id(),
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'status' => 'issued',
            ]);
        });

        return redirect()->route('transactions.index')->with('success', 'Book issued successfully.');
    }

    public function markReturned(BorrowTransaction $transaction)
    {
        if ($transaction->status === 'returned') {
            return back()->with('success', 'This book is already returned.');
        }

        DB::transaction(function () use ($transaction) {
            $transaction = BorrowTransaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
            $book = Book::whereKey($transaction->book_id)->lockForUpdate()->firstOrFail();

            $book->quantity_available = min($book->quantity_total, $book->quantity_available + 1);
            $book->save();

            $transaction->update([
                'returned_by' => auth()->id(),
                'return_date' => Carbon::today(),
                'status' => 'returned',
            ]);
        });

        return redirect()->route('transactions.index')->with('success', 'Book returned successfully.');
    }

    public function history()
    {
        $member = auth()->user()->member;
        $transactions = $member
            ? $member->transactions()->with('book.category')->latest('issue_date')->paginate(12)
            : collect();

        return view('transactions.history', compact('member', 'transactions'));
    }
}
