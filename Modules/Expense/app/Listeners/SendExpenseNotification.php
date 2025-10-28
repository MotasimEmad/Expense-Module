<?php

namespace Modules\Expense\app\Listeners;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SendExpenseNotification
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle($event): void  {
        DB::table('notifications')->insert([
            'id' => Str::uuid(),
            'type' => 'expense_created',
            'expense_id' => $event->expense->id,
            'title' => $event->expense->title,
            'amount' => $event->expense->amount,
            'message' => 'A new expense has been created',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
