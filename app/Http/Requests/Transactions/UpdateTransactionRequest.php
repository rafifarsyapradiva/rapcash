<?php

namespace App\Http\Requests\Transactions;

class UpdateTransactionRequest extends TransactionPayloadRequest
{
    /**
     * The key to be used for the view error bag.
     *
     * @var string
     */
    protected $errorBag = 'transactionUpdate';
}
