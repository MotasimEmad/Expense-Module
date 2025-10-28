<?php

namespace Modules\Expense\app\Http\Controllers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Modules\Expense\app\Http\Requests\CreateExpenseRequest;
use Modules\Expense\app\Http\Requests\UpdateExpenseRequest;
use Modules\Expense\app\Services\ExpenseService;
use Modules\Expense\app\Transformers\ExpenseResource;

class ExpenseController
{
    private $service;

    public function __construct(ExpenseService $service)
    {
        $this->service = $service;
    }

    /**
     * List all expenses.
     *
     * @queryParam category string Optional. Filter expenses by category. Example: office
     * @queryParam from date Optional. Filter expenses from this date. Example: 2025-10-01
     * @queryParam to date Optional. Filter expenses to this date. Example: 2025-10-31
     *
     * @response 200 {
     *    "data": [
     *        {
     *            "id": "uuid",
     *            "title": "Office Supplies",
     *            "amount": 150.50,
     *            "category": "office",
     *            "expense_date": "2025-10-28",
     *            "notes": "Bought pens and notebooks",
     *            "created_at": "2025-10-28 12:00:00",
     *            "updated_at": "2025-10-28 12:00:00"
     *        }
     *    ]
     * }
     */
    public function index(Request $request)
    {
        $expenses = $this->service->get($request->all());
        return ExpenseResource::collection($expenses);
    }

    /**
     * Create a new expense.
     *
     * @bodyParam title string required Expense title. Example: Office Supplies
     * @bodyParam amount number required Expense amount. Example: 150.50
     * @bodyParam category string required Expense category. Example: office
     * @bodyParam expense_date date required Expense date. Example: 2025-10-28
     * @bodyParam notes string Nullable notes about the expense. Example: Bought pens and notebooks
     *
     * @response 201 {
     *    "id": "uuid",
     *    "title": "Office Supplies",
     *    "amount": 150.50,
     *    "category": "office",
     *    "expense_date": "2025-10-28",
     *    "notes": "Bought pens and notebooks",
     *    "created_at": "2025-10-28 12:00:00",
     *    "updated_at": "2025-10-28 12:00:00"
     * }
     */
    public function store(CreateExpenseRequest $request)
    {
        $expense = $this->service->create($request->validated());
        return response()->json(new ExpenseResource($expense), Response::HTTP_CREATED);
    }

    /**
     * Update an existing expense.
     *
     * @urlParam id string required Expense UUID
     * @bodyParam title string Expense title. Example: Office Supplies
     * @bodyParam amount number Expense amount. Example: 150.50
     * @bodyParam category string Expense category. Example: office
     * @bodyParam expense_date date Expense date. Example: 2025-10-28
     * @bodyParam notes string Nullable notes. Example: Bought pens and notebooks
     *
     * @response 200 {
     *    "id": "uuid",
     *    "title": "Office Supplies Updated",
     *    "amount": 160.00,
     *    "category": "office",
     *    "expense_date": "2025-10-28",
     *    "notes": "Bought pens and notebooks",
     *    "created_at": "2025-10-28 12:00:00",
     *    "updated_at": "2025-10-28 12:05:00"
     * }
     * @response 404 {
     *    "message": "Expense not found"
     * }
     */
    public function update(UpdateExpenseRequest $request, string $id)
    {
        try {
            $expense = $this->service->update($id, $request->validated());
            return response()->json(new ExpenseResource($expense), Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Expense not found'], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Delete an expense.
     *
     * @urlParam id string required Expense UUID
     *
     * @response 200 {
     *    "message": "Deleted successfully"
     * }
     * @response 404 {
     *    "message": "Expense not found"
     * }
     */
    public function destroy(string $id)
    {
        try {
            $this->service->delete($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Expense not found'], Response::HTTP_NOT_FOUND);
        }
    }
}
