<?php

namespace Hachther\MeSomb\Helper;

use Hachther\MeSomb\Builder\DepositBuilder;
use Hachther\MeSomb\Model\Deposit;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasDeposits
{
    /**
     * Model Deposits.
     *
     * @return MorphMany
     */
    public function deposits()
    {
        return $this->morphMany(Deposit::class, 'depositable');
    }

    /**
     * Make Deposit.
     */
    public function deposit(?string $receiver = null, float|int|null $amount = null, ?string $service = null): DepositBuilder
    {
        return new DepositBuilder($this, $receiver, $amount, $service);
    }
}
