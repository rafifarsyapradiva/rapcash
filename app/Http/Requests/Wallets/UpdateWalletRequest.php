<?php

namespace App\Http\Requests\Wallets;

use App\Models\Wallet;

class UpdateWalletRequest extends StoreWalletRequest
{
    /**
     * The key to be used for the view error bag.
     *
     * @var string
     */
    protected $errorBag = 'walletUpdate';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $wallet = $this->route('wallet');

        return $wallet instanceof Wallet
            && ($this->user()?->can('update', $wallet) ?? false);
    }
}
