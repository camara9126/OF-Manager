<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion Chariots — OFOOD SN</title>
    <meta name="description" content="Plateforme de gestion centralisée des chariots food : clôtures journalières, comptabilité et suivi des gérants.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-50 text-gray-800">
    <div class="min-h-full flex flex-col">

        {{-- Header --}}
        <header class="bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between items-center">
                    <a href="/" class="flex items-center gap-2 text-lg font-bold text-orange-600">
                        🍔 <span>Gestion Chariots</span>
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-lg transition">
                        Se connecter
                    </a>
                </div>
            </div>
        </header>

        {{-- Hero --}}
        <main class="flex-1">
            <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center">
                <h1 class="text-3xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                    La gestion de vos chariots food,<br class="hidden sm:block">
                    <span class="text-orange-600">centralisée et simplifiée.</span>
                </h1>
                <p class="mt-6 max-w-2xl mx-auto text-base sm:text-lg text-gray-600">
                    Suivez les clôtures journalières de chaque chariot, validez les montants en caisse,
                    consultez la comptabilité globale et pilotez votre réseau depuis une seule plateforme.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-lg transition">
                        Accéder à mon espace
                    </a>
                </div>
                <p class="mt-4 text-xs text-gray-400">
                    L'accès est réservé aux administrateurs et gérants. Les comptes sont créés par l'administrateur.
                </p>
            </section>

            {{-- Fonctionnalités --}}
            <section class="bg-white border-t border-gray-100">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
                    <h2 class="text-center text-2xl font-bold text-gray-900 mb-12">Ce que vous pouvez faire</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                        <div class="p-6 rounded-xl border border-gray-100 hover:shadow-md transition">
                            <div class="text-3xl mb-3">🏪</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Gérer les chariots</h3>
                            <p class="text-sm text-gray-600">Créez vos chariots, affectez des gérants et suivez leur activité en temps réel.</p>
                        </div>

                        <div class="p-6 rounded-xl border border-gray-100 hover:shadow-md transition">
                            <div class="text-3xl mb-3">💰</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Clôtures journalières</h3>
                            <p class="text-sm text-gray-600">Chaque gérant déclare sa caisse en fin de journée. L'admin valide ou rejette.</p>
                        </div>

                        <div class="p-6 rounded-xl border border-gray-100 hover:shadow-md transition">
                            <div class="text-3xl mb-3">📊</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Comptabilité</h3>
                            <p class="text-sm text-gray-600">Visualisez les montants encaissés par mois et par année, avec le détail des dépenses.</p>
                        </div>

                        <div class="p-6 rounded-xl border border-gray-100 hover:shadow-md transition">
                            <div class="text-3xl mb-3">🍔</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Catalogue produits</h3>
                            <p class="text-sm text-gray-600">Gérez un catalogue global et personnalisez les prix par chariot.</p>
                        </div>

                        <div class="p-6 rounded-xl border border-gray-100 hover:shadow-md transition">
                            <div class="text-3xl mb-3">🔔</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Alertes automatiques</h3>
                            <p class="text-sm text-gray-600">Recevez une notification si un chariot n'a pas déclaré sa clôture.</p>
                        </div>

                        <div class="p-6 rounded-xl border border-gray-100 hover:shadow-md transition">
                            <div class="text-3xl mb-3">📱</div>
                            <h3 class="font-semibold text-gray-900 mb-2">Pensé pour le mobile</h3>
                            <p class="text-sm text-gray-600">Interface optimisée pour smartphone : les gérants déclarent depuis le terrain.</p>
                        </div>

                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="bg-gray-900 text-gray-400">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} OFOOD SN — Gestion Chariots. Tous droits réservés.</p>
            </div>
        </footer>

    </div>
</body>
</html>