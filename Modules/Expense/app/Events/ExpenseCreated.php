<?php

namespace Modules\Expense\app\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Expense\app\Models\Expense;

class ExpenseCreated
{
    use SerializesModels;

    public $expense;

    public function __construct(Expense $expense)
    {
        $this->expense = $expense;
    }
}
