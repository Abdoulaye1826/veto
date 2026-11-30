<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="login-page">
    <div class="login-layout">
        <section class="login-brand-panel" aria-label="Présentation du cabinet">
            <div class="login-brand">
                <img
                    class="login-brand__logo"
                    src="{{ asset('images/elevage-service/elevage-services.svg') }}"
                    alt=""
                >
                <span>Elevage Service</span>
            </div>
            <p class="login-brand-panel__message">
                Un espace de travail pour le suivi des patients, des consultations et des traitements.
            </p>
        </section>

        <section class="login-content" aria-labelledby="login-title">
            <h1 class="login-content__title" id="login-title">Connexion</h1>
            <p class="login-content__subtitle">Accédez à votre espace vétérinaire.</p>

            @if($errors->any())
                <div class="ui-alert ui-alert--error" role="alert" aria-live="assertive">
                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                    <div class="ui-alert__content">
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form class="login-form" method="POST" action="{{ route('login') }}">
                @csrf

                <x-form-group
                    id="email"
                    label="Adresse e-mail"
                    :error="$errors->first('email')"
                >
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="ui-field"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        @if($errors->has('email')) aria-describedby="email-error" aria-invalid="true" @endif
                        required
                        autofocus
                    >
                </x-form-group>

                <x-form-group
                    id="password"
                    label="Mot de passe"
                    :error="$errors->first('password')"
                >
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="ui-field"
                        autocomplete="current-password"
                        @if($errors->has('password')) aria-describedby="password-error" aria-invalid="true" @endif
                        required
                    >
                </x-form-group>

                <label class="ui-form-check" for="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Se souvenir de moi</span>
                </label>

                <x-button type="submit" variant="primary" icon="bi-box-arrow-in-right" block>
                    Se connecter
                </x-button>
            </form>

            <footer class="login-footer">
                © {{ date('Y') }} {{ config('app.name') }} — Cabinet vétérinaire
            </footer>
        </section>
    </div>
</main>
</body>
</html>
