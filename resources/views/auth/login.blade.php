<x-guest-layout>
    <x-jet-authentication-card>
        <x-slot name="logo">
            <div class="d-flex">
                <span class="h1 text-success mt-2 mr-2">CRM</span>
                <img class="ml-auto" src="logo.png" alt="logo">
            </div>
        </x-slot>
        <x-jet-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif
        <form method="GET" action="{{route('authenticate')}}">
            @csrf

            <div>
                <span class="h4">Introduzca sus datos de acceso:</span>
            </div>
            <div class="mt-4">
                <x-jet-label for="email" value="{{ __('E-mail') }}" />
                <x-jet-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            </div>
            <div class="mt-4">
                <x-jet-label for="password" value="{{ __('Contraseña') }}" />
                <x-jet-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>
            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-jet-checkbox id="remember_me" name="remember" />
                    <span class="ml-2 text-sm text-gray-600">{{ __('Recuerdame') }}</span>
                </label>
            </div>
            <div class="flex items-center justify-end mt-4">
                <x-jet-button class="ml-4 bg-success">
                    {{ __('Entrar') }}
                </x-jet-button>
            </div>
        </form>
    </x-jet-authentication-card>
</x-guest-layout>
