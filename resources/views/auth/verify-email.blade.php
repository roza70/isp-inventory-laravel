<x-guest-layout>
    <div class="isp-auth-panel">
    <header class="isp-auth-heading">
        <span class="isp-auth-heading-icon" aria-hidden="true"><i class="bi bi-envelope-check"></i></span>
        <div>
            <h1>{{ __('Verify your email') }}</h1>
            <p>
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
            </p>
        </div>
    </header>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success isp-auth-status" role="status">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="isp-auth-actions">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div class="isp-auth-form-actions">
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="isp-inline-action">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
    </div>
</x-guest-layout>
