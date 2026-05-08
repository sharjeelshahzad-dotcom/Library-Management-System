<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowTransaction;
use App\Models\Member;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('member')) {
            $member = $user->member;
            $transactions = $member
                ? $member->transactions()->with('book.category')->latest()->limit(8)->get()
                : collect();

            return view('dashboard', [
                'member' => $member,
                'transactions' => $transactions,
                'stats' => [
                    'borrowed' => $member ? $member->transactions()->where('status', 'issued')->count() : 0,
                    'returned' => $member ? $member->transactions()->where('status', 'returned')->count() : 0,
                    'overdue' => $member ? $member->transactions()
                        ->where('status', 'issued')
                        ->whereDate('due_date', '<', Carbon::today())
                        ->count() : 0,
                    'availableBooks' => Book::where('quantity_available', '>', 0)->count(),
                ],
            ]);
        }

        return view('dashboard', [
            'stats' => [
                'books' => Book::count(),
                'members' => Member::count(),
                'issued' => BorrowTransaction::where('status', 'issued')->count(),
                'returned' => BorrowTransaction::where('status', 'returned')->count(),
                'overdue' => BorrowTransaction::where('status', 'issued')
                    ->whereDate('due_date', '<', Carbon::today())
                    ->count(),
            ],
            'transactions' => BorrowTransaction::with(['book', 'member'])
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
