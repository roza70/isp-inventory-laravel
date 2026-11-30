<x-app-layout>
    <x-slot name="header">
        <div class="isp-profile-page-heading">
            <h1>
                {{ __('Profile') }}
            </h1>
            <p>{{ __('Manage your profile information, password and account settings.') }}</p>
        </div>
    </x-slot>

    <div class="isp-profile-page">
        <div class="isp-profile-sections">
            <section class="card isp-profile-card">
                <div class="card-body">
                    <div class="isp-profile-content">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </section>

            <section class="card isp-profile-card">
                <div class="card-body">
                    <div class="isp-profile-content">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </section>

            <section class="card isp-profile-card isp-profile-danger-card">
                <div class="card-body">
                    <div class="isp-profile-content">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
