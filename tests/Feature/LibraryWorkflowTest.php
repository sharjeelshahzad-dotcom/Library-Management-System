<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BorrowTransaction;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_dashboard_loads(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Recent Transactions');
    }

    public function test_member_cannot_manage_members(): void
    {
        $memberUser = User::where('role', 'member')->firstOrFail();

        $this->actingAs($memberUser)
            ->get('/members')
            ->assertForbidden();
    }

    public function test_issue_and_return_updates_book_availability(): void
    {
        $librarian = User::where('role', 'librarian')->firstOrFail();
        $book = Book::where('quantity_available', '>', 0)->firstOrFail();
        $member = Member::active()->firstOrFail();
        $startingAvailability = $book->quantity_available;

        $this->actingAs($librarian)
            ->post('/transactions', [
                'book_id' => $book->id,
                'member_id' => $member->id,
                'issue_date' => now()->format('Y-m-d'),
                'due_date' => now()->addDays(14)->format('Y-m-d'),
            ])
            ->assertRedirect('/transactions');

        $this->assertSame($startingAvailability - 1, $book->fresh()->quantity_available);

        $transaction = BorrowTransaction::where('book_id', $book->id)
            ->where('member_id', $member->id)
            ->where('status', 'issued')
            ->latest()
            ->firstOrFail();

        $this->actingAs($librarian)
            ->patch("/transactions/{$transaction->id}/return")
            ->assertRedirect('/transactions');

        $this->assertSame($startingAvailability, $book->fresh()->quantity_available);
        $this->assertSame('returned', $transaction->fresh()->status);
    }
}
