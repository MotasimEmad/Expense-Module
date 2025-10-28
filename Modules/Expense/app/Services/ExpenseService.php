<?php

namespace Modules\Expense\app\Services;

use Illuminate\Support\Carbon;
use Modules\Expense\app\Repositories\ExpenseRepository;
use Modules\Expense\app\Events\ExpenseCreated;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ExpenseService
{
    private $repository;

    public function __construct(ExpenseRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(array $filters = [])
    {
        return $this->repository->filter($filters);
    }

    public function create(array $data)
    {
        if (isset($data['expense_date'])) {
            $data['expense_date'] = Carbon::createFromFormat('d-m-Y', $data['expense_date'])
                ->format('Y-m-d');
        }

        $event = $this->repository->create($data);
        event(new ExpenseCreated($event));

        return $event;
    }

    public function update(string $id, array $data)
    {
        try {
            if (isset($data['expense_date'])) {
                $data['expense_date'] = Carbon::createFromFormat('d-m-Y', $data['expense_date'])
                    ->format('Y-m-d');
            }

            return $this->repository->update($id, $data);
        } catch (NotFoundHttpException $e) {
            throw new NotFoundHttpException('Expense not found');
        }
    }

    public function delete(string $id)
    {
        try {
            return $this->repository->delete($id);
        } catch (NotFoundHttpException $e) {
            throw new NotFoundHttpException('Expense not found');
        }
    }
}
