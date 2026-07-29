<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GestAgri - Portail Producteur</title>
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
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-ci-green shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <img src="{{ asset('logo.svg') }}" alt="GestAgri" class="h-10 w-auto">
                    <span class="ml-3 text-white font-bold text-lg">Portail Producteur</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('portail.dashboard') }}" class="text-white hover:text-ci-orange transition {{ request()->routeIs('portail.dashboard') ? 'border-b-2 border-ci-orange' : '' }}">Accueil</a>
                    <a href="{{ route('portail.parcelles') }}" class="text-white hover:text-ci-orange transition {{ request()->routeIs('portail.parcelles') ? 'border-b-2 border-ci-orange' : '' }}">Parcelles</a>
                    <a href="{{ route('portail.distributions') }}" class="text-white hover:text-ci-orange transition {{ request()->routeIs('portail.distributions') ? 'border-b-2 border-ci-orange' : '' }}">Intrants</a>
                    <a href="{{ route('portail.profil') }}" class="text-white hover:text-ci-orange transition {{ request()->routeIs('portail.profil') ? 'border-b-2 border-ci-orange' : '' }}">Profil</a>
                    <form method="POST" action="{{ route('portail.logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-white hover:text-red-300 transition ml-4">Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-400 text-center py-4 mt-8">
        <p>&copy; {{ date('Y') }} GestAgri - Système de Gestion Agricole | Côte d'Ivoire</p>
    </footer>
</body>
</html>
