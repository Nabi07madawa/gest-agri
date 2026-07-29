<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GestAgri - Connexion Producteur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'ci-green': '#009A44',
                        'ci-orange': '#FF8200',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-ci-green to-green-800 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-6">
            <img src="{{ asset('logo.svg') }}" alt="GestAgri" class="h-12 w-auto mx-auto mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Portail Producteur</h1>
            <p class="text-gray-500">Connectez-vous pour accéder à votre espace</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('portail.login.post') }}">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ci-green focus:border-ci-green">
            </div>
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ci-green focus:border-ci-green">
            </div>
            <button type="submit" class="w-full bg-ci-green hover:bg-green-700 text-white font-bold py-3 rounded-lg transition">
                Se connecter
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="/" class="text-ci-green hover:underline text-sm">Retour à l'accueil</a>
            <span class="text-gray-300 mx-2">|</span>
            <a href="/admin" class="text-gray-500 hover:underline text-sm">Accès Administrateur</a>
        </div>
    </div>
</body>
</html>
