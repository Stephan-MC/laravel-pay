<?php

namespace Hachther\MeSomb\Helper;

use Hachther\MeSomb\Builder\PaymentBuilder;
use Hachther\MeSomb\Model\Payment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasPayments
{
    /**
     * Model Collect.
     *
     * @return MorphMany
     */
    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    /**
     * Make Collect.
     */
    public function payment(?string $payer = null, float|int|null $amount = null, ?string $service = null): PaymentBuilder
    {
        return new PaymentBuilder($this, $payer, $amount, $service);
    }
}
