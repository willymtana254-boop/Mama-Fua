<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <div class="mt-4">
            <x-input-label for="role" value="I am a" />
            <select id="role" name="role" class="block mt-1 w-full rounded-md border-gray-300" onchange="document.getElementById('fua-fields').hidden = this.value !== 'mama_fua'">
                <option value="client">Client (I need laundry or cleaning)</option>
                <option value="mama_fua">Mama fua (I offer services)</option>
            </select>
        </div>

        <div id="fua-fields" hidden>
            <div class="mt-4"><x-input-label for ="phone" value="WhatsApp phone" /><x-text-input id="phone" name="phone" class="block mt-1 w-full" placeholder="0712345678" /></div>
            <div class="mt-4"><x-input-label for ="area"  value="Area you serve"/><x-text-input id="area" name="area" class="block mt-1 w-full"/></div>
            <div class="mt-4"><x-input-label for ="services" value="services" value="Services(comma separated)"/><x-text-input id="services" name="services" class="block mt-1 w-full" placeholder="Washing clothes, Ironing, House cleaning"/></div>
        </div>
    </form>
</x-guest-layout>
