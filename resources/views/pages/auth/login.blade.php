<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Войдите в аккаунт')" :description="__('Введите ваш логин пароль и нажмите кнопку войти')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />


        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Login Address -->
            <flux:input
                name="login"
                :label="__('Логин')"
                :value="old('login')"
                type="text"
                required
                autofocus
                autocomplete="login"
                placeholder="Логин"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Пароль')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Пароль')"
                    viewable
                />

                <!-- @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif -->
            </div>

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Запомни меня')" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('Войти') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Нет аккаунта?') }}</span>
            <flux:link :href="route('register')" wire:navigate>{{ __('Зарегистрироваться') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
