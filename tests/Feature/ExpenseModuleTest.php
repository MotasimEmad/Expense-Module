<?php

namespace Modules\Expense\tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExpenseModuleTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function can_create_expense()
    {
        $data = [
            'title' => 'Office Supplies',
            'amount' => 150.50,
            'category' => 'office',
            'expense_date' => '28-10-2025',
            'notes' => 'Bought pens and notebooks',
        ];

        // Post JSON to API
        $response = $this->postJson('/api/expenses', $data);

        // Assert 201 status
        $response->assertStatus(201);

        // Assert JSON structure
        $response->assertJsonStructure([
            'id',
            'title',
            'amount',
            'category',
            'expense_date',
            'notes',
            'created_at',
            'updated_at'
        ]);

        // Assert DB record exists
        $this->assertDatabaseHas('expenses', [
            'title' => 'Office Supplies',
            'amount' => 150.50,
            'category' => 'office',
        ]);
    }
}
