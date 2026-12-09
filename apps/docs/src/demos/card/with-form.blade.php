<x-jds::card style="width: min(100%, 28rem);">
    <x-jds::card.header>
        <x-jds::card.title>Login</x-jds::card.title>
        <x-jds::card.description>Enter your credentials to access your account</x-jds::card.description>
    </x-jds::card.header>

    <form id="card-login">
        <x-jds::card.content>
            <div class="login-fields">
                <x-jds::text-field>
                    <x-jds::label for="card-email">Email</x-jds::label>
                    <x-jds::input id="card-email" type="email" name="email" autocomplete="username" placeholder="email@example.com" variant="secondary" />
                </x-jds::text-field>
                <x-jds::text-field>
                    <x-jds::label for="card-password">Password</x-jds::label>
                    <x-jds::input id="card-password" type="password" name="password" autocomplete="current-password" placeholder="••••••••" variant="secondary" />
                </x-jds::text-field>
            </div>
        </x-jds::card.content>
        <x-jds::card.footer style="flex-direction: column; gap: .5rem; margin-top: 1rem;">
            <x-jds::button type="submit" full-width>Sign In</x-jds::button>
            <x-jds::link href="#card-login" style="align-self:center; font-size:14px">Forgot password?</x-jds::link>
            <output class="login-feedback" hidden role="status"></output>
        </x-jds::card.footer>
    </form>
</x-jds::card>

<style>
    .login-fields { display: grid; gap: 1rem; }
    .login-feedback { position: absolute; inset: 100% 0 auto; margin-top: .25rem; color: var(--jds-muted); font-size: .875rem; text-align: center; }
</style>

<script>
    const form = document.getElementById('card-login');
    form.addEventListener('submit', event => {
        event.preventDefault();
        const feedback = form.querySelector('output');
        feedback.value = 'Form submitted successfully!';
        feedback.hidden = false;
    });
</script>
