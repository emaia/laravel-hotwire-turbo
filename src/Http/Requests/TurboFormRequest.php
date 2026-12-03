<?php

namespace Emaia\LaravelHotwireTurbo\Http\Requests;

use Emaia\LaravelHotwireTurbo\Http\FrameSourceResolver;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class TurboFormRequest extends FormRequest
{
    /**
     * Apply the validation redirect and error bag without overriding a response, redirect or bag already set.
     *
     * @throws RuntimeException When a Turbo Frame request has no safe source URL.
     */
    public function withValidationRedirect(ValidationException $exception): ValidationException
    {
        if ($exception->response !== null) {
            return $exception;
        }

        if ($exception->redirectTo === null) {
            $exception->redirectTo($this->validationRedirectUrl());
        }

        if ($exception->errorBag === 'default') {
            $exception->errorBag($this->errorBag);
        }

        return $exception;
    }

    /** Redirect back to the frame source when validation fails inside a Turbo Frame. */
    protected function failedValidation(Validator $validator): void
    {
        $exception = $validator->getException();

        throw (new $exception($validator))
            ->errorBag($this->errorBag)
            ->redirectTo($this->validationRedirectUrl());
    }

    /** Route the frame source through getRedirectUrl() to keep subclass overrides working. */
    private function validationRedirectUrl(): string
    {
        if ($this->wasFromTurboFrame()) {
            $this->redirect = app(FrameSourceResolver::class)->resolveValidationRedirect($this);
        }

        return $this->getRedirectUrl();
    }
}
