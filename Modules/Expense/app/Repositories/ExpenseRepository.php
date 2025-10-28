<?php

namespace Modules\Expense\app\Repositories;

use Modules\Expense\app\Models\Expense;

class ExpenseRepository
{
    public function all()
    {
        return Expense::latest()->get();
    }

    public function find(string $id)
    {
        return Expense::findOrFail($id);
    }

    public function create(array $data)
    {
        return Expense::create($data);
    }

    public function update(string $id, array $data)
    {
        $expense = $this->find($id);
        $expense->update($data);
        return $expense;
    }

    public function delete(string $id)
    {
        $expense = $this->find($id);
        return $expense->delete();
    }

    public function filter(array $filters)
    {
        $query = Expense::query();

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (!empty($filters['from']) && !empty($filters['to'])) {
            $query->whereBetween('expense_date', [$filters['from'], $filters['to']]);
        }

        return $query->latest()->get();
    }

}
