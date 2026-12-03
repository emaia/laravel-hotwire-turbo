<?php

use Emaia\LaravelHotwireTurbo\Http\Requests\TurboFormRequest;
use Emaia\LaravelHotwireTurbo\Testing\InteractsWithTurbo;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

uses(InteractsWithTurbo::class);

class ProfileUpdateRequest extends TurboFormRequest
{
    public function rules(): array
    {
        return ['name' => 'required'];
    }
}

class PreparedFrameProfileUpdateRequest extends TurboFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->headers->set('Turbo-Frame', 'profile-form');
    }

    public function rules(): array
    {
        return ['name' => 'required'];
    }
}

beforeEach(function () {
    Route::post('/profile', function (ProfileUpdateRequest $request) {
        // Validation failed, never reached
    });

    Route::post('/prepared-profile', function (PreparedFrameProfileUpdateRequest $request) {
        // Validation failed, never reached
    });
});

it('redirects to _turbo_frame_src input when present in turbo frame request', function () {
    $response = $this->fromTurboFrame('profile-form')
        ->post('/profile', [
            'name' => '',
            '_turbo_frame_src' => url('/profile'),
        ]);

    $response->assertRedirect('/profile');
});

it('falls back to session previous url when _turbo_frame_src is absent', function () {
    session()->setPreviousUrl(url('/dashboard'));

    $response = $this->fromTurboFrame('profile-form')
        ->post('/profile', ['name' => '']);

    $response->assertRedirect('/dashboard');
});

it('uses X-Turbo-Frame-Src when the explicit input is absent', function () {
    $response = $this->fromTurboFrame('profile-form')
        ->withHeader('X-Turbo-Frame-Src', '/profile?tab=header')
        ->post('/profile', ['name' => '']);

    $response->assertRedirect('/profile?tab=header');
});

it('tries the header after an invalid explicit input', function () {
    $response = $this->fromTurboFrame('profile-form')
        ->withHeader('X-Turbo-Frame-Src', '/profile?tab=header')
        ->post('/profile', [
            'name' => '',
            '_turbo_frame_src' => ['https://evil.example'],
        ]);

    $response->assertRedirect('/profile?tab=header');
});

it('tries the session fallback after invalid explicit sources', function () {
    session()->setPreviousUrl(url('/dashboard'));

    $response = $this->fromTurboFrame('profile-form')
        ->withHeader('X-Turbo-Frame-Src', 'javascript:alert(1)')
        ->post('/profile', [
            'name' => '',
            '_turbo_frame_src' => 'https://evil.example/phishing',
        ]);

    $response->assertRedirect('/dashboard');
});

it('throws RuntimeException when no input, header, or session previous url', function () {
    $this->withoutExceptionHandling();

    session()->setPreviousUrl('');

    $this->expectException(RuntimeException::class);

    $this->fromTurboFrame('profile-form')
        ->post('/profile', ['name' => '']);
});

it('accepts relative URL in _turbo_frame_src', function () {
    $response = $this->fromTurboFrame('profile-form')
        ->post('/profile', [
            'name' => '',
            '_turbo_frame_src' => '/profile?tab=settings',
        ]);

    $response->assertRedirect('/profile?tab=settings');
});

it('throws when every provided source is invalid', function () {
    $this->withoutExceptionHandling();
    session()->setPreviousUrl('');

    $this->expectException(RuntimeException::class);

    $this->fromTurboFrame('profile-form')
        ->withHeader('X-Turbo-Frame-Src', 'javascript:alert(1)')
        ->post('/profile', [
            'name' => '',
            '_turbo_frame_src' => 'https://evil.com/phishing',
        ]);
});

it('does not alter redirect for non-turbo-frame requests', function () {
    $response = $this->post('/profile', ['name' => '']);

    $response->assertRedirect('/');
});

it('uses the prepared FormRequest to detect the frame request', function () {
    $response = $this->post('/prepared-profile', [
        'name' => '',
        '_turbo_frame_src' => '/prepared-profile',
    ]);

    $response->assertRedirect('/prepared-profile');
});

it('trusts the current request host when it differs from APP_URL host', function () {
    config()->set('app.url', 'http://localhost:8000');

    $response = $this->fromTurboFrame('profile-form')
        ->post('http://127.0.0.1:8000/profile', [
            'name' => '',
            '_turbo_frame_src' => 'http://127.0.0.1:8000/profile',
        ]);

    $response->assertRedirect('http://127.0.0.1:8000/profile');
});

it('trusts hosts listed in turbo.trusted_redirect_hosts config', function () {
    config()->set('turbo.trusted_redirect_hosts', ['staging.example.com']);

    $response = $this->fromTurboFrame('profile-form')
        ->post('/profile', [
            'name' => '',
            '_turbo_frame_src' => 'https://staging.example.com/profile',
        ]);

    $response->assertRedirect('https://staging.example.com/profile');
});

it('accepts full URLs as entries in turbo.trusted_redirect_hosts config', function () {
    config()->set('turbo.trusted_redirect_hosts', ['https://staging.example.com']);

    $response = $this->fromTurboFrame('profile-form')
        ->post('/profile', [
            'name' => '',
            '_turbo_frame_src' => 'https://staging.example.com/profile',
        ]);

    $response->assertRedirect('https://staging.example.com/profile');
});

class VersionedProfileUpdateRequest extends TurboFormRequest
{
    protected $redirect = '/profile/edit';

    protected $errorBag = 'profile';

    public function rules(): array
    {
        return [];
    }
}

class PresetRedirectValidationException extends ValidationException
{
    public function __construct($validator, $response = null, $errorBag = 'default')
    {
        parent::__construct($validator, $response, $errorBag);

        $this->redirectTo('/preset');
    }
}

class CustomExceptionProfileUpdateRequest extends TurboFormRequest
{
    protected $redirect = '/profile/edit';

    public function rules(): array
    {
        return ['name' => 'required'];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->setException(PresetRedirectValidationException::class);
    }
}

describe('failedValidation with a custom exception', function () {
    beforeEach(function () {
        Route::post('/custom-exception-profile', function (CustomExceptionProfileUpdateRequest $request) {
            // Validation failed, never reached
        });
    });

    it('prefers the frame source over the redirect set by the exception', function () {
        $response = $this->fromTurboFrame('profile-form')
            ->post('/custom-exception-profile', ['_turbo_frame_src' => '/profile/frame']);

        $response->assertRedirect('/profile/frame');
    });

    it('prefers the request redirect over the redirect set by the exception', function () {
        $response = $this->post('/custom-exception-profile');

        $response->assertRedirect('/profile/edit');
    });
});

function staleVersionException(): ValidationException
{
    return ValidationException::withMessages([
        'version' => 'The record was changed by someone else.',
    ]);
}

describe('withValidationRedirect', function () {
    beforeEach(function () {
        Route::post('/versioned-profile', function (VersionedProfileUpdateRequest $request) {
            throw $request->withValidationRedirect(staleVersionException());
        });

        Route::post('/versioned-profile/explicit', function (VersionedProfileUpdateRequest $request) {
            throw $request->withValidationRedirect(
                staleVersionException()->redirectTo('/conflicts')->errorBag('conflicts')
            );
        });

        Route::post('/versioned-profile/response', function (VersionedProfileUpdateRequest $request) {
            $exception = staleVersionException();
            $exception->response = response('<turbo-frame id="profile-form">Stale</turbo-frame>', 422);

            throw $request->withValidationRedirect($exception);
        });
    });

    it('redirects to the _turbo_frame_src input inside a turbo frame', function () {
        $response = $this->fromTurboFrame('profile-form')
            ->post('/versioned-profile', ['_turbo_frame_src' => '/profile/frame']);

        $response->assertRedirect('/profile/frame');
        $response->assertSessionHasErrors('version', errorBag: 'profile');
    });

    it('redirects to the X-Turbo-Frame-Src header inside a turbo frame', function () {
        $response = $this->fromTurboFrame('profile-form')
            ->withHeader('X-Turbo-Frame-Src', '/profile/frame?tab=header')
            ->post('/versioned-profile');

        $response->assertRedirect('/profile/frame?tab=header');
    });

    it('falls back to the session previous url inside a turbo frame', function () {
        session()->setPreviousUrl(url('/dashboard'));

        $response = $this->fromTurboFrame('profile-form')
            ->post('/versioned-profile');

        $response->assertRedirect('/dashboard');
    });

    it('throws RuntimeException when a turbo frame has no safe source', function () {
        $this->withoutExceptionHandling();
        session()->setPreviousUrl('');

        $this->expectException(RuntimeException::class);

        $this->fromTurboFrame('profile-form')
            ->withHeader('X-Turbo-Frame-Src', 'javascript:alert(1)')
            ->post('/versioned-profile');
    });

    it('uses the request redirect url outside a turbo frame', function () {
        $response = $this->post('/versioned-profile');

        $response->assertRedirect('/profile/edit');
        $response->assertSessionHasErrors('version', errorBag: 'profile');
    });

    it('keeps a redirect and error bag already set on the exception', function () {
        session()->setPreviousUrl('');

        $response = $this->fromTurboFrame('profile-form')
            ->post('/versioned-profile/explicit');

        $response->assertRedirect('/conflicts');
        $response->assertSessionHasErrors('version', errorBag: 'conflicts');
    });

    it('returns an exception with a response untouched', function () {
        session()->setPreviousUrl('');

        $response = $this->fromTurboFrame('profile-form')
            ->post('/versioned-profile/response');

        $response->assertStatus(422);
        $response->assertSee('Stale');
    });
});
