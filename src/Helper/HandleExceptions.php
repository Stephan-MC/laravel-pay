<?php

namespace Hachther\MeSomb\Helper;

use Hachther\MeSomb\Exceptions;
use Illuminate\Http\Client\Response;

trait HandleExceptions
{
    public array $errorCodes = [
        'subscriber-insufficient-balance' => Exceptions\InsufficientBalanceException::class,
        'application-not-found' => Exceptions\ApplicationNotFoundException::class,
        'subscriber-not-found' => Exceptions\AccountNotFound::class,
        'subscriber-invalid-length' => Exceptions\InvalidPhoneNumberException::class,
        'subscriber-invalid-secret-code' => Exceptions\InvalidPinException::class,
        'subscriber-invalid-min-amount' => Exceptions\InvalidAmountException::class,
        'subscriber-invalid-max-amount' => Exceptions\InvalidAmountException::class,
        'invalid-amount' => Exceptions\InvalidAmountException::class,
        'subscriber-limit-reached' => Exceptions\AccountLimitReachedException::class,
        'subscriber-withdrawal-failed' => Exceptions\WithdrawalFailedException::class,
        'subscriber-timeout' => Exceptions\TimeoutException::class,
        'subscriber-internal-error' => Exceptions\TimeoutException::class,
        'provider-application-problem' => Exceptions\ProviderApplicationProblemException::class,
        'provider-second-number-not-found' => Exceptions\ProviderSecondNumberNotFoundException::class,
        'not_authenticated' => Exceptions\AuthenticationException::class,
        'generic-error' => Exceptions\GenericException::class,
        'unknown-issue' => Exceptions\UnknownIssue::class,
    ];

    /**
     * @throws Exceptions\InvalidClientRequestException When the client sends an invalid request (HTTP 400) with an unrecognized error code
     * @throws Exceptions\ApplicationNotFoundException The mesomb application ID doesn't exist
     * @throws Exceptions\InvalidPhoneNumberException When the account number submitted was invalid
     * @throws Exceptions\InsufficientBalanceException When the transaction was initiated but the user's balance was insufficient
     * @throws Exceptions\AccountNotFound The account used for payment/deposit was not found or doesn't exist
     * @throws Exceptions\InvalidPinException When the subscriber entered an invalid PIN or secret code
     * @throws Exceptions\InvalidAmountException When the transaction amount is invalid, below the minimum, or exceeds the maximum limit
     * @throws Exceptions\AccountLimitReachedException When the subscriber account has reached its transaction limit
     * @throws Exceptions\WithdrawalFailedException When a failure occurs during money withdrawal
     * @throws Exceptions\TimeoutException When the subscriber request times out or encounters an internal provider error
     * @throws Exceptions\ProviderApplicationProblemException When there is an issue with the service provider
     * @throws Exceptions\ProviderSecondNumberNotFoundException When the second number of the account is not a valid provider number
     * @throws Exceptions\AuthenticationException When authentication with the MeSomb API fails
     * @throws Exceptions\GenericException When a generic error is returned by the MeSomb API
     * @throws Exceptions\UnknownIssue When an unknown issue occurs during the request
     * @throws Exceptions\PermissionDeniedException When the request is unauthorized or forbidden (HTTP 401/403)
     * @throws Exceptions\ServerException When an unexpected server error is returned by the MeSomb API
     * @throws Exceptions\ServiceNotFoundException When the requested MeSomb service or endpoint is not found (HTTP 404)
     */
    public function handleException(Response $response): void
    {
        if (! config('mesomb.throw_exceptions')) {
            return;
        }

        \Log::info('Mesomb Respnose Data:', ['headers' => $response->headers(), 'body' => $response->json()]);

        $body = (object) $response->json();

        switch ($response->status()) {
            case 404:
                throw new Exceptions\ServiceNotFoundException($body->detail);
            case 403:
            case 401:
                throw new Exceptions\PermissionDeniedException($body->detail);
            case 400:
                if (isset($this->errorCodes[$body->code])) {
                    $class = $this->errorCodes[$body->code];
                    throw new $class($body->detail);
                } else {
                    throw new Exceptions\InvalidClientRequestException($body->detail);
                }
            default:
                throw new Exceptions\ServerException($body->detail);
        }
    }
}
