<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BorrowTransaction;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@library.test'],
            ['name' => 'Admin User', 'role' => 'admin', 'password' => 'password']
        );

        $librarian = User::updateOrCreate(
            ['email' => 'librarian@library.test'],
            ['name' => 'Librarian User', 'role' => 'librarian', 'password' => 'password']
        );

        $memberUser = User::updateOrCreate(
            ['email' => 'member@library.test'],
            ['name' => 'Member User', 'role' => 'member', 'password' => 'password']
        );

        $categories = collect([
            ['name' => 'Computer Science', 'description' => 'Programming, databases, and software engineering.'],
            ['name' => 'Business', 'description' => 'Management, finance, and entrepreneurship.'],
            ['name' => 'Literature', 'description' => 'Classic and modern literature.'],
            ['name' => 'Science', 'description' => 'Physics, biology, chemistry, and general science.'],
        ])->mapWithKeys(fn ($category) => [
            $category['name'] => Category::updateOrCreate(['name' => $category['name']], $category),
        ]);

        $books = collect([
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => '9780132350884', 'category' => 'Computer Science', 'quantity_total' => 4, 'quantity_available' => 3],
            ['title' => 'Database System Concepts', 'author' => 'Abraham Silberschatz', 'isbn' => '9780078022159', 'category' => 'Computer Science', 'quantity_total' => 3, 'quantity_available' => 2],
            ['title' => 'The Lean Startup', 'author' => 'Eric Ries', 'isbn' => '9780307887894', 'category' => 'Business', 'quantity_total' => 2, 'quantity_available' => 2],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'isbn' => '9780141439518', 'category' => 'Literature', 'quantity_total' => 5, 'quantity_available' => 5],
            ['title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'isbn' => '9780553380163', 'category' => 'Science', 'quantity_total' => 2, 'quantity_available' => 1],
        ])->mapWithKeys(function ($book) use ($categories) {
            $category = $categories[$book['category']];
            unset($book['category']);
            $book['category_id'] = $category->id;

            return [
                $book['isbn'] => Book::updateOrCreate(['isbn' => $book['isbn']], $book),
            ];
        });

        $member = Member::updateOrCreate(
            ['email' => 'member@library.test'],
            [
                'user_id' => $memberUser->id,
                'name' => 'Member User',
                'phone' => '0300-1111111',
                'address' => 'Main Campus, Lahore',
                'status' => 'active',
            ]
        );

        $secondMember = Member::updateOrCreate(
            ['email' => 'sara.member@library.test'],
            [
                'name' => 'Sara Ahmed',
                'phone' => '0300-2222222',
                'address' => 'Block B, Karachi',
                'status' => 'active',
            ]
        );

        BorrowTransaction::updateOrCreate(
            ['book_id' => $books['9780132350884']->id, 'member_id' => $member->id, 'issue_date' => Carbon::today()->subDays(4)],
            [
                'issued_by' => $librarian->id,
                'due_date' => Carbon::today()->addDays(10),
                'status' => 'issued',
            ]
        );

        BorrowTransaction::updateOrCreate(
            ['book_id' => $books['9780553380163']->id, 'member_id' => $secondMember->id, 'issue_date' => Carbon::today()->subDays(20)],
            [
                'issued_by' => $admin->id,
                'due_date' => Carbon::today()->subDays(6),
                'status' => 'issued',
            ]
        );

        BorrowTransaction::updateOrCreate(
            ['book_id' => $books['9780078022159']->id, 'member_id' => $member->id, 'issue_date' => Carbon::today()->subDays(30)],
            [
                'issued_by' => $librarian->id,
                'returned_by' => $librarian->id,
                'due_date' => Carbon::today()->subDays(16),
                'return_date' => Carbon::today()->subDays(18),
                'status' => 'returned',
            ]
        );
    }
}
