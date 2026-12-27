<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroVision - Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.3/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.3/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment@1.0.1/dist/chartjs-adapter-moment.min.js"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1a5e3a 0%, #0d2818 100%);
        }
        .sidebar {
            transition: all 0.3s ease;
            width: 280px;
        }
        .sidebar-collapsed {
            width: 80px;
        }
        .sidebar-item {
            transition: all 0.2s ease;
        }
        .sidebar-item:hover {
            transform: translateX(5px);
        }
        .main-content {
            transition: all 0.3s ease;
            margin-left: 280px;
        }
        .main-content-collapsed {
            margin-left: 80px;
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        #farmMap {
            height: 400px;
            border-radius: 0.75rem;
            z-index: 0;
        }
        .notification-dot {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 12px;
            height: 12px;
            background-color: #ef4444;
            border-radius: 50%;
        }
        .active-menu {
            background-color: #e5e7eb;
            border-left: 4px solid #1a5e3a;
        }
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
            }
            .sidebar-collapsed {
                width: 0;
                overflow: hidden;
            }
            .main-content {
                margin-left: 80px;
            }
            .main-content-collapsed {
                margin-left: 0;
            }
            .sidebar-text {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <?php include "../API/templates/sidebar.php"; ?>
    <!-- Main Content -->
    <div id="main-content" class="main-content">
        <!-- Header -->
        <header class="gradient-bg text-white shadow-lg">
            <div class="container mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <button onclick="toggleSidebar()" class="mr-4 text-white focus:outline-none lg:hidden">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-xl font-bold">Analytique Agricole</h1>
                    </div>
                    <div class="flex space-x-4 items-center">
                        <div class="relative">
                            <button onclick="showNotificationPanel()" class="p-2 rounded-full hover:bg-white hover:bg-opacity-20 relative">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="notification-dot"></span>
                            </button>
                            <div id="notificationPanel" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-xl z-50 border border-gray-200">
                                <div class="p-3 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                                    <h3 class="font-semibold text-gray-800">Notifications (3)</h3>
                                </div>
                                <div class="max-h-60 overflow-y-auto">
                                    <div class="p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Alerte météo: Fortes pluies prévues</p>
                                        <p class="text-xs text-gray-500">Il y a 2 heures</p>
                                    </div>
                                    <div class="p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Nouvelle subvention disponible</p>
                                        <p class="text-xs text-gray-500">Hier</p>
                                    </div>
                                    <div class="p-3 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Votre rapport de sol est prêt</p>
                                        <p class="text-xs text-gray-500">15 Nov 2024</p>
                                    </div>
                                </div>
                                <div class="p-2 bg-gray-50 rounded-b-lg text-center">
                                    <a href="#" class="text-sm text-blue-600 hover:underline">Voir toutes</a>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 bg-white bg-opacity-20 px-3 py-1 rounded-full">
                            <div class="w-8 h-8 rounded-full bg-green-200 flex items-center justify-center">
                                <i class="fas fa-user text-green-800"></i>
                            </div>
                            <span class="hidden md:inline">Admin</span>
                            <button onclick="showUserMenu()" class="ml-1">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Menu utilisateur -->
                <div id="userMenu" class="hidden absolute right-4 mt-2 w-48 bg-white rounded-md shadow-lg z-50 border border-gray-200">
                    <div class="py-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user-circle mr-2"></i>Profil
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-cog mr-2"></i>Paramètres
                        </a>
                        <div class="border-t border-gray-200"></div>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt mr-2"></i>Déconnexion
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Contenu de la page Analytics -->
        <div class="container mx-auto px-4 py-8">
            <!-- En-tête analytique -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                        <i class="fas fa-chart-line text-green-600 mr-3"></i>Tableau Analytique
                    </h2>
                    <p class="text-gray-600">Analyse des données agricoles et tendances</p>
                </div>
                <div class="flex space-x-2">
                    <select class="p-2 border border-gray-300 rounded-lg text-sm">
                        <option>Derniers 30 jours</option>
                        <option>Derniers 90 jours</option>
                        <option>Cette année</option>
                        <option>Année précédente</option>
                    </select>
                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                        <i class="fas fa-download mr-1"></i>Exporter
                    </button>
                </div>
            </div>
            
            <!-- Statistiques clés -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
                <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Rendement Moyen</p>
                            <p class="text-xl md:text-2xl font-bold text-green-600">3.2 t/ha</p>
                            <p class="text-xs text-green-600 flex items-center">
                                <i class="fas fa-arrow-up mr-1"></i> +12% vs 2023
                            </p>
                        </div>
                        <i class="fas fa-chart-line text-2xl md:text-3xl text-green-600 opacity-20"></i>
                    </div>
                </div>
                <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Superficie Cultivée</p>
                            <p class="text-xl md:text-2xl font-bold text-blue-600">87 ha</p>
                            <p class="text-xs text-blue-600 flex items-center">
                                <i class="fas fa-map-marked-alt mr-1"></i> 5 régions
                            </p>
                        </div>
                        <i class="fas fa-tractor text-2xl md:text-3xl text-blue-600 opacity-20"></i>
                    </div>
                </div>
                <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Coût Moyen/ha</p>
                            <p class="text-xl md:text-2xl font-bold text-purple-600">$420</p>
                            <p class="text-xs text-purple-600 flex items-center">
                                <i class="fas fa-dollar-sign mr-1"></i> -8% vs 2023
                            </p>
                        </div>
                        <i class="fas fa-money-bill-wave text-2xl md:text-3xl text-purple-600 opacity-20"></i>
                    </div>
                </div>
                <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Profitabilité</p>
                            <p class="text-xl md:text-2xl font-bold text-yellow-600">+18%</p>
                            <p class="text-xs text-yellow-600 flex items-center">
                                <i class="fas fa-chart-pie mr-1"></i> +5% vs 2023
                            </p>
                        </div>
                        <i class="fas fa-hand-holding-usd text-2xl md:text-3xl text-yellow-600 opacity-20"></i>
                    </div>
                </div>
            </div>
            
            <!-- Graphiques principaux -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Rendement par culture -->
                <div class="bg-white rounded-xl shadow-md p-4 md:p-6">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-seedling text-green-600 mr-2"></i>Rendement par Culture
                    </h3>
                    <div class="chart-container" style="height: 300px;">
                        <canvas id="yieldByCropChart"></canvas>
                    </div>
                    <div class="mt-4 text-xs text-gray-600">
                        <p>Données basées sur les rapports des 90 derniers jours</p>
                    </div>
                </div>
                
                <!-- Tendances temporelles -->
                <div class="bg-white rounded-xl shadow-md p-4 md:p-6">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-calendar-alt text-blue-600 mr-2"></i>Tendances Temporelles
                    </h3>
                    <div class="chart-container" style="height: 300px;">
                        <canvas id="timeTrendsChart"></canvas>
                    </div>
                    <div class="mt-4 text-xs text-gray-600">
                        <p>Comparaison des rendements sur les 12 derniers mois</p>
                    </div>
                </div>
            </div>
            
            <!-- Analyse géographique -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-8">
                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-map-marked-alt text-purple-600 mr-2"></i>Analyse Géographique
                </h3>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2">
                        <div id="analyticsMap" style="height: 400px;"></div>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800 mb-2">Performances par Région</h4>
                        <div class="space-y-3">
                            <div class="p-3 bg-green-50 rounded-lg">
                                <div class="flex justify-between">
                                    <p class="font-medium">Kinshasa</p>
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">+15%</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Rendement moyen: 3.5 t/ha</p>
                                <p class="text-xs text-green-600 mt-1">Meilleure performance</p>
                            </div>
                            <div class="p-3 bg-yellow-50 rounded-lg">
                                <div class="flex justify-between">
                                    <p class="font-medium">Kongo Central</p>
                                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">+8%</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Rendement moyen: 3.1 t/ha</p>
                                <p class="text-xs text-yellow-600 mt-1">Stable</p>
                            </div>
                            <div class="p-3 bg-red-50 rounded-lg">
                                <div class="flex justify-between">
                                    <p class="font-medium">Nord-Kivu</p>
                                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded">-5%</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Rendement moyen: 2.6 t/ha</p>
                                <p class="text-xs text-red-600 mt-1">Problèmes climatiques</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Analyse des coûts -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-8">
                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-money-bill-wave text-yellow-600 mr-2"></i>Analyse des Coûts
                </h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-medium text-gray-800 mb-2">Répartition des Coûts</h4>
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="costDistributionChart"></canvas>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800 mb-2">Optimisation Possible</h4>
                        <div class="p-4 bg-blue-50 rounded-lg">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 mt-1">
                                    <i class="fas fa-lightbulb text-blue-600"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-blue-800">Opportunités d'économie</p>
                                    <div class="mt-2 text-sm text-gray-700">
                                        <ul class="list-disc pl-5 space-y-1">
                                            <li>Réduction de 15% sur les engrais avec achat groupé</li>
                                            <li>Optimisation irrigation pourrait économiser 20% d'eau</li>
                                            <li>Rotation des cultures pour réduire les traitements</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2">
                            <div class="border border-gray-200 rounded-lg p-2 text-center">
                                <p class="text-xs text-gray-500">Économie Potentielle</p>
                                <p class="font-bold text-green-600">$125/ha</p>
                            </div>
                            <div class="border border-gray-200 rounded-lg p-2 text-center">
                                <p class="text-xs text-gray-500">Augmentation Profitabilité</p>
                                <p class="font-bold text-purple-600">+8%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recommandations -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6">
                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-lightbulb text-green-600 mr-2"></i>Recommandations Intelligentes
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                <i class="fas fa-tint text-green-600"></i>
                            </div>
                            <h4 class="font-semibold">Optimisation Eau</h4>
                        </div>
                        <p class="text-sm text-gray-600">Réduction de 15% possible de la consommation d'eau avec irrigation goutte-à-goutte</p>
                        <button class="mt-3 text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Voir plan</button>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                <i class="fas fa-seedling text-blue-600"></i>
                            </div>
                            <h4 class="font-semibold">Rotation Cultures</h4>
                        </div>
                        <p class="text-sm text-gray-600">Plan suggéré: Maïs → Haricot → Arachide pour améliorer la santé du sol</p>
                        <button class="mt-3 text-xs bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Planifier</button>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                                <i class="fas fa-shopping-cart text-purple-600"></i>
                            </div>
                            <h4 class="font-semibold">Achats Groupés</h4>
                        </div>
                        <p class="text-sm text-gray-600">23 agriculteurs près de vous cherchent à acheter des semences - économisez 20%</p>
                        <button class="mt-3 text-xs bg-purple-600 text-white px-3 py-1 rounded hover:bg-purple-700">Rejoindre</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h4 class="text-lg font-bold mb-4">AgroVision</h4>
                        <p class="text-gray-300">Plateforme intelligente de gestion agricole avec analyses prédictives et outils de décision avancés.</p>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-4">Contact</h4>
                        <div class="space-y-2">
                            <p class="text-gray-300"><i class="fas fa-phone mr-2"></i> +243 81 234 5678</p>
                            <p class="text-gray-300"><i class="fas fa-envelope mr-2"></i> contact@agrovision.cd</p>
                            <p class="text-gray-300"><i class="fas fa-map-marker-alt mr-2"></i> Kinshasa, RD Congo</p>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-4">Assistance</h4>
                        <div class="space-y-2">
                            <a href="#" class="block text-gray-300 hover:text-white">Centre d'Aide</a>
                            <a href="#" class="block text-gray-300 hover:text-white">FAQ</a>
                            <a href="#" class="block text-gray-300 hover:text-white">Support Technique</a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-700 mt-8 pt-4 text-center text-gray-400">
                    <p>&copy; 2024 AgroVision. Tous droits réservés.</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Variables globales
        let map;
        let isSidebarCollapsed = false;

        // Gestion du sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleIcon = document.getElementById('sidebar-toggle-icon');
            
            isSidebarCollapsed = !isSidebarCollapsed;
            
            if (isSidebarCollapsed) {
                sidebar.classList.add('sidebar-collapsed');
                mainContent.classList.add('main-content-collapsed');
                toggleIcon.classList.remove('fa-chevron-left');
                toggleIcon.classList.add('fa-chevron-right');
                document.querySelectorAll('.sidebar-text').forEach(el => el.style.display = 'none');
            } else {
                sidebar.classList.remove('sidebar-collapsed');
                mainContent.classList.remove('main-content-collapsed');
                toggleIcon.classList.remove('fa-chevron-right');
                toggleIcon.classList.add('fa-chevron-left');
                document.querySelectorAll('.sidebar-text').forEach(el => el.style.display = 'inline');
            }
        }

        // Gestion du menu utilisateur
        function showUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        }

        function hideUserMenu() {
            document.getElementById('userMenu').classList.add('hidden');
        }

        // Gestion du panneau de notifications
        function showNotificationPanel() {
            const panel = document.getElementById('notificationPanel');
            panel.classList.toggle('hidden');
        }

        // Fermer le panneau de notifications en cliquant à l'extérieur
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#notificationPanel') && !e.target.closest('[onclick="showNotificationPanel()"]')) {
                document.getElementById('notificationPanel').classList.add('hidden');
            }
            if (!e.target.closest('#userMenu') && !e.target.closest('[onclick="showUserMenu()"]')) {
                hideUserMenu();
            }
        });

        // Initialisation des graphiques
        function initCharts() {
            // Graphique de rendement par culture
            const yieldCropCtx = document.getElementById('yieldByCropChart');
            if (yieldCropCtx) {
                new Chart(yieldCropCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Maïs', 'Haricot', 'Arachide', 'Manioc', 'Autres'],
                        datasets: [{
                            label: 'Rendement (t/ha)',
                            data: [3.5, 1.8, 2.1, 4.2, 2.8],
                            backgroundColor: [
                                '#3b82f6',
                                '#10b981',
                                '#f59e0b',
                                '#8b5cf6',
                                '#64748b'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.raw.toFixed(1) + ' t/ha';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Rendement (t/ha)'
                                }
                            }
                        }
                    }
                });
            }
            
            // Graphique des tendances temporelles
            const trendsCtx = document.getElementById('timeTrendsChart');
            if (trendsCtx) {
                const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
                const currentMonth = new Date().getMonth();
                const orderedMonths = months.slice(currentMonth + 1).concat(months.slice(0, currentMonth + 1));
                
                new Chart(trendsCtx, {
                    type: 'line',
                    data: {
                        labels: orderedMonths,
                        datasets: [{
                            label: 'Rendement Maïs (t/ha)',
                            data: [2.8, 3.0, 3.2, 3.1, 3.4, 3.5, 3.3, 3.6, 3.4, 3.2, 3.0, 2.9],
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        }, {
                            label: 'Rendement Haricot (t/ha)',
                            data: [1.5, 1.6, 1.7, 1.8, 1.9, 1.8, 1.7, 1.8, 1.9, 1.8, 1.7, 1.6],
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + context.raw.toFixed(1) + ' t/ha';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Rendement (t/ha)'
                                }
                            }
                        }
                    }
                });
            }
            
            // Graphique de répartition des coûts
            const costCtx = document.getElementById('costDistributionChart');
            if (costCtx) {
                new Chart(costCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Engrais', 'Semences', 'Main d\'œuvre', 'Irrigation', 'Traitements', 'Autres'],
                        datasets: [{
                            data: [35, 25, 20, 10, 5, 5],
                            backgroundColor: [
                                '#3b82f6',
                                '#10b981',
                                '#f59e0b',
                                '#8b5cf6',
                                '#ef4444',
                                '#64748b'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' + context.raw + '%';
                                    }
                                }
                            }
                        },
                        cutout: '70%'
                    }
                });
            }
        }
        
        // Initialisation de la carte
        function initMap() {
            if (document.getElementById('analyticsMap')) {
                map = L.map('analyticsMap').setView([-4.0383, 21.7587], 6);
                
                // Couche de base OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);
                
                // Ajouter des marqueurs avec différentes couleurs selon le rendement
                const regions = [
                    { name: 'Kinshasa', lat: -4.325, lng: 15.322, yield: 3.5, color: 'green' },
                    { name: 'Kongo Central', lat: -5.5, lng: 13.5, yield: 3.1, color: 'blue' },
                    { name: 'Kwilu', lat: -5.0, lng: 18.0, yield: 2.8, color: 'orange' },
                    { name: 'Nord-Kivu', lat: -1.5, lng: 29.0, yield: 2.6, color: 'red' }
                ];
                
                regions.forEach(region => {
                    L.circleMarker([region.lat, region.lng], {
                        radius: 15,
                        fillColor: region.color,
                        color: '#fff',
                        weight: 1,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map).bindPopup(`
                        <b>${region.name}</b><br>
                        Rendement moyen: ${region.yield} t/ha
                    `);
                });
            }
        }

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            initCharts();
            initMap();
            
            // Fermer le sidebar sur les petits écrans
            if (window.innerWidth < 1024) {
                toggleSidebar();
            }
        });
    </script>
</body>
</html>