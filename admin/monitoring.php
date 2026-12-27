<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroGPS - Monitoring Agricole</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.3/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.3/dist/leaflet.css">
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
        #monitoringMap {
            height: 500px;
            border-radius: 0.75rem;
            z-index: 0;
        }
        .risk-high {
            border-left: 4px solid #ef4444;
        }
        .risk-medium {
            border-left: 4px solid #f59e0b;
        }
        .risk-low {
            border-left: 4px solid #10b981;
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
        .sensor-value {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .sensor-good {
            color: #10b981;
        }
        .sensor-warning {
            color: #f59e0b;
        }
        .sensor-danger {
            color: #ef4444;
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
    <!-- Sidebar calling -->
    <?php include "../API/templates/sidebar.php" ; ?>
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
                        <h1 class="text-xl font-bold" id="page-title">Monitoring agricole</h1>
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
                                        <p class="text-sm font-medium text-gray-800">Alerte: Température élevée</p>
                                        <p class="text-xs text-gray-500">Champ Maïs1 - Il y a 2 heures</p>
                                    </div>
                                    <div class="p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Capteur déconnecté</p>
                                        <p class="text-xs text-gray-500">Champ Haricot2 - Hier</p>
                                    </div>
                                    <div class="p-3 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Nouveau rapport disponible</p>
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
                            <i class="fas fa-user mr-2"></i>Profil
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

        <!-- Contenu principal -->
        <div class="container mx-auto px-4 py-8">
            <!-- Tableau de bord -->
            <div id="dashboard-section" class="content-section">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-tachometer-alt text-green-600 mr-3"></i>Monitoring Agricole
                </h2>
                
                <!-- Statistiques -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
                    <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Champs surveillés</p>
                                <p class="text-xl md:text-2xl font-bold text-green-600">24</p>
                                <p class="text-xs text-green-600 flex items-center">
                                    <i class="fas fa-map-marker-alt mr-1"></i> 3 régions
                                </p>
                            </div>
                            <i class="fas fa-tractor text-2xl md:text-3xl text-green-600 opacity-20"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Capteurs actifs</p>
                                <p class="text-xl md:text-2xl font-bold text-blue-600">87</p>
                                <p class="text-xs text-blue-600 flex items-center">
                                    <i class="fas fa-check-circle mr-1"></i> 92% connectés
                                </p>
                            </div>
                            <i class="fas fa-microchip text-2xl md:text-3xl text-blue-600 opacity-20"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Alertes aujourd'hui</p>
                                <p class="text-xl md:text-2xl font-bold text-yellow-600">5</p>
                                <p class="text-xs text-yellow-600 flex items-center">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> 2 critiques
                                </p>
                            </div>
                            <i class="fas fa-bell text-2xl md:text-3xl text-yellow-600 opacity-20"></i>
                        </div>
                    </div>
                    <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Interventions</p>
                                <p class="text-xl md:text-2xl font-bold text-purple-600">12</p>
                                <p class="text-xs text-purple-600 flex items-center">
                                    <i class="fas fa-tasks mr-1"></i> 3 en cours
                                </p>
                            </div>
                            <i class="fas fa-clipboard-list text-2xl md:text-3xl text-purple-600 opacity-20"></i>
                        </div>
                    </div>
                </div>

                <!-- Cartographie et alertes -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-4 md:p-6">
                        <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-map-marked-alt text-green-600 mr-2"></i>Cartographie des Champs
                        </h3>
                        <div id="monitoringMap"></div>
                    </div>
                    
                    <!-- Alertes récentes -->
                    <div class="bg-white rounded-xl shadow-md p-4 md:p-6">
                        <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>Alertes Récentes
                        </h3>
                        <div class="space-y-4 max-h-[500px] overflow-y-auto">
                            <div class="p-3 rounded-lg risk-high bg-red-50">
                                <div class="flex justify-between">
                                    <p class="font-medium text-red-800">Température élevée</p>
                                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded">Critique</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Champ Maïs1: 38°C à 12:45</p>
                                <p class="text-xs text-red-700 mt-2">Risque pour les cultures</p>
                                <button class="mt-2 text-xs bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Intervenir</button>
                            </div>
                            <div class="p-3 rounded-lg risk-medium bg-yellow-50">
                                <div class="flex justify-between">
                                    <p class="font-medium text-yellow-800">Humidité faible</p>
                                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Moyen</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Champ Haricot2: 35% à 10:30</p>
                                <p class="text-xs text-yellow-700 mt-2">Irrigation recommandée</p>
                                <button class="mt-2 text-xs bg-yellow-600 text-white px-3 py-1 rounded hover:bg-yellow-700">Planifier</button>
                            </div>
                            <div class="p-3 rounded-lg risk-low bg-green-50">
                                <div class="flex justify-between">
                                    <p class="font-medium text-green-800">Capteur déconnecté</p>
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Faible</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Champ Arachide3: Sonde #45</p>
                                <p class="text-xs text-green-700 mt-2">Dernière connexion: hier</p>
                                <button class="mt-2 text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Vérifier</button>
                            </div>
                            <div class="p-3 rounded-lg bg-blue-50">
                                <div class="flex justify-between">
                                    <p class="font-medium text-blue-800">Mise à jour logicielle</p>
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Info</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Version 2.3 disponible</p>
                                <p class="text-xs text-blue-700 mt-2">Améliorations de performance</p>
                                <button class="mt-2 text-xs bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Mettre à jour</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Données des capteurs -->
                <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-8">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-microchip text-blue-600 mr-2"></i>Données des Capteurs en Temps Réel
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-temperature-high text-blue-600"></i>
                                </div>
                                <h4 class="font-semibold">Température</h4>
                            </div>
                            <div class="flex justify-between items-end">
                                <div>
                                    <p class="text-gray-500 text-sm">Moyenne</p>
                                    <p class="sensor-value sensor-good">26.4°C</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Max</p>
                                    <p class="sensor-value sensor-warning">32.1°C</p>
                                </div>
                            </div>
                            <div class="mt-2 h-40">
                                <canvas id="tempChart"></canvas>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-tint text-green-600"></i>
                                </div>
                                <h4 class="font-semibold">Humidité Sol</h4>
                            </div>
                            <div class="flex justify-between items-end">
                                <div>
                                    <p class="text-gray-500 text-sm">Moyenne</p>
                                    <p class="sensor-value sensor-good">58%</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Min</p>
                                    <p class="sensor-value sensor-danger">32%</p>
                                </div>
                            </div>
                            <div class="mt-2 h-40">
                                <canvas id="humidityChart"></canvas>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-cloud-rain text-purple-600"></i>
                                </div>
                                <h4 class="font-semibold">Pluviométrie</h4>
                            </div>
                            <div class="flex justify-between items-end">
                                <div>
                                    <p class="text-gray-500 text-sm">24h</p>
                                    <p class="sensor-value">12mm</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">7 jours</p>
                                    <p class="sensor-value">45mm</p>
                                </div>
                            </div>
                            <div class="mt-2 h-40">
                                <canvas id="rainChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cartographie détaillée -->
            <div id="map-section" class="content-section hidden">
                <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-8">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-map-marked-alt text-green-600 mr-3"></i>Cartographie des Exploitations
                    </h2>
                    
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-800">Visualisation géographique des champs surveillés</h3>
                        <div class="flex space-x-2">
                            <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-sm">
                                <i class="fas fa-layer-group mr-1"></i>Couches
                            </button>
                            <button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">
                                <i class="fas fa-filter mr-1"></i>Filtrer
                            </button>
                        </div>
                    </div>
                    
                    <div id="detailedMap" class="h-[600px] rounded-lg"></div>
                    
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border border-gray-200 rounded-lg p-3">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full bg-green-500 mr-2"></div>
                                <span class="text-sm">Statut normal (18)</span>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-3">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full bg-yellow-500 mr-2"></div>
                                <span class="text-sm">Alertes mineures (4)</span>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-3">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded-full bg-red-500 mr-2"></div>
                                <span class="text-sm">Alertes critiques (2)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gestion des capteurs -->
            <div id="sensors-section" class="content-section hidden">
                <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-8">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-microchip text-blue-600 mr-3"></i>Gestion des Capteurs
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-check-circle text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Capteurs actifs</h4>
                                    <p class="text-2xl font-bold text-green-600">78</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Capteurs inactifs</h4>
                                    <p class="text-2xl font-bold text-red-600">9</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-tools text-yellow-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Maintenance</h4>
                                    <p class="text-2xl font-bold text-yellow-600">5</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Capteur</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Champ</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dernière lecture</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">SENS-45</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Champ Maïs1</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Température</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Aujourd'hui 12:45</td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Actif</span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3">Détails</button>
                                        <button class="text-gray-600 hover:text-gray-900">Config</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">SENS-78</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Champ Haricot2</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Humidité</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Aujourd'hui 11:30</td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Actif</span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3">Détails</button>
                                        <button class="text-gray-600 hover:text-gray-900">Config</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">SENS-12</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Champ Arachide3</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Pluviométrie</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">Hier 18:15</td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Intermittent</span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-blue-600 hover:text-blue-900 mr-3">Détails</button>
                                        <button class="text-gray-600 hover:text-gray-900">Config</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Rapports -->
            <div id="reports-section" class="content-section hidden">
                <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-8">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-file-alt text-purple-600 mr-3"></i>Rapports de Monitoring
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-temperature-high text-blue-600"></i>
                                </div>
                                <h4 class="font-semibold">Rapport Température</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Analyse des tendances thermiques</p>
                            <button class="w-full bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 flex items-center justify-center">
                                <i class="fas fa-download mr-2"></i>Télécharger
                            </button>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-tint text-green-600"></i>
                                </div>
                                <h4 class="font-semibold">Rapport Humidité</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Analyse de l'humidité des sols</p>
                            <button class="w-full bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700 flex items-center justify-center">
                                <i class="fas fa-download mr-2"></i>Télécharger
                            </button>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-exclamation-triangle text-purple-600"></i>
                                </div>
                                <h4 class="font-semibold">Rapport Alertes</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Historique des alertes et interventions</p>
                            <button class="w-full bg-purple-600 text-white px-3 py-2 rounded hover:bg-purple-700 flex items-center justify-center">
                                <i class="fas fa-download mr-2"></i>Télécharger
                            </button>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-800 mb-3">Générer un rapport personnalisé</h3>
                        <form class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Type de rapport</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg">
                                    <option>Sélectionner...</option>
                                    <option>Analyse complète</option>
                                    <option>Performance capteurs</option>
                                    <option>Alertes et incidents</option>
                                    <option>Personnalisé</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Période</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg">
                                    <option>7 derniers jours</option>
                                    <option>30 derniers jours</option>
                                    <option>3 derniers mois</option>
                                    <option>Personnalisée</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Format</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg">
                                    <option>PDF</option>
                                    <option>Excel</option>
                                    <option>CSV</option>
                                </select>
                            </div>
                            <div class="md:col-span-3">
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                    <i class="fas fa-file-export mr-2"></i>Générer le rapport
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h4 class="text-lg font-bold mb-4">AgroGPS Monitoring</h4>
                        <p class="text-gray-300">Plateforme de surveillance agricole intelligente avec IoT et analyses en temps réel.</p>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-4">Contact</h4>
                        <div class="space-y-2">
                            <p class="text-gray-300"><i class="fas fa-phone mr-2"></i> +243 81 234 5678</p>
                            <p class="text-gray-300"><i class="fas fa-envelope mr-2"></i> support@agrovision.cd</p>
                            <p class="text-gray-300"><i class="fas fa-map-marker-alt mr-2"></i> Kinshasa, RD Congo</p>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-4">Assistance</h4>
                        <div class="space-y-2">
                            <a href="#" class="block text-gray-300 hover:text-white">Documentation</a>
                            <a href="#" class="block text-gray-300 hover:text-white">FAQ</a>
                            <a href="#" class="block text-gray-300 hover:text-white">Support 24/7</a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-700 mt-8 pt-4 text-center text-gray-400">
                    <p>&copy; 2024 AgroGPS. Tous droits réservés. v2.3.1</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Variables globales
        let map, detailedMap;
        let isSidebarCollapsed = false;
        let tempChart, humidityChart, rainChart;

        // Fonction pour basculer le sidebar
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

        // Fermer les panneaux en cliquant à l'extérieur
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#notificationPanel') && !e.target.closest('[onclick="showNotificationPanel()"]')) {
                document.getElementById('notificationPanel').classList.add('hidden');
            }
            if (!e.target.closest('#userMenu') && !e.target.closest('[onclick="showUserMenu()"]')) {
                hideUserMenu();
            }
        });

        // Gestion du menu actif
        function setActiveMenu(sectionId) {
            // Masquer toutes les sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.add('hidden');
            });
            
            // Afficher la section correspondante
            document.getElementById(`${sectionId}-section`).classList.remove('hidden');
            
            // Mettre à jour le menu actif
            document.querySelectorAll('.sidebar-item').forEach(item => {
                item.classList.remove('active-menu');
            });
            
            // Trouver l'élément de menu correspondant et l'activer
            const menuItems = document.querySelectorAll('.sidebar-item');
            for (let item of menuItems) {
                if (item.getAttribute('onclick').includes(sectionId)) {
                    item.classList.add('active-menu');
                    
                    // Mettre à jour le titre de la page
                    const pageTitle = item.querySelector('.sidebar-text').textContent;
                    document.getElementById('page-title').textContent = pageTitle;
                    break;
                }
            }
            
            // Initialiser les éléments spécifiques à la section
            if (sectionId === 'map') {
                initDetailedMap();
            }
        }

        // Initialisation de la carte principale
        function initMap() {
            if (document.getElementById('monitoringMap')) {
                map = L.map('monitoringMap').setView([-4.0383, 21.7587], 6);
                
                // Couche de base OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);
                
                // Ajouter des marqueurs pour les champs surveillés
                addFieldMarkers(map);
            }
        }

        // Initialisation de la carte détaillée
        function initDetailedMap() {
            if (document.getElementById('detailedMap') && !detailedMap) {
                detailedMap = L.map('detailedMap').setView([-4.0383, 21.7587], 8);
                
                // Couche de base OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(detailedMap);
                
                // Ajouter des marqueurs pour les champs surveillés
                addFieldMarkers(detailedMap);
                
                // Ajouter une couche de contrôle des couches
                const baseLayers = {
                    "Carte Standard": L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png'),
                    "Imagerie Satellite": L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}')
                };
                
                L.control.layers(baseLayers).addTo(detailedMap);
            }
        }

        // Ajouter des marqueurs de champs à une carte
        function addFieldMarkers(mapInstance) {
            // Données simulées des champs
            const fields = [
                {
                    id: 1,
                    name: "Champ Maïs1",
                    location: [-4.3383, 21.7587],
                    type: "maize",
                    status: "critical",
                    temp: 38,
                    humidity: 45,
                    lastUpdate: "12:45"
                },
                {
                    id: 2,
                    name: "Champ Haricot2",
                    location: [-4.1383, 21.9587],
                    type: "beans",
                    status: "warning",
                    temp: 28,
                    humidity: 35,
                    lastUpdate: "11:30"
                },
                {
                    id: 3,
                    name: "Champ Arachide3",
                    location: [-4.2383, 21.5587],
                    type: "peanuts",
                    status: "normal",
                    temp: 26,
                    humidity: 58,
                    lastUpdate: "10:15"
                }
            ];
            
            // Ajouter chaque champ à la carte
            fields.forEach(field => {
                let iconColor, statusText;
                
                if (field.status === "critical") {
                    iconColor = 'red';
                    statusText = 'Critique';
                } else if (field.status === "warning") {
                    iconColor = 'orange';
                    statusText = 'Alerte';
                } else {
                    iconColor = 'green';
                    statusText = 'Normal';
                }
                
                const marker = L.marker(field.location, {
                    icon: L.divIcon({
                        className: 'field-marker',
                        html: `<i class="fas fa-tractor text-${iconColor}-600"></i>`,
                        iconSize: [24, 24]
                    })
                }).addTo(mapInstance);
                
                // Popup avec les informations du champ
                marker.bindPopup(`
                    <div class="font-bold">${field.name}</div>
                    <div class="text-sm mt-1">
                        <span class="font-medium">Statut:</span> 
                        <span class="text-${iconColor}-600">${statusText}</span>
                    </div>
                    <div class="text-sm">
                        <span class="font-medium">Température:</span> ${field.temp}°C
                    </div>
                    <div class="text-sm">
                        <span class="font-medium">Humidité:</span> ${field.humidity}%
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Dernière mise à jour: ${field.lastUpdate}
                    </div>
                `);
            });
        }

        // Initialisation des graphiques de capteurs
        function initSensorCharts() {
            // Graphique de température
            const tempCtx = document.getElementById('tempChart');
            if (tempCtx) {
                tempChart = new Chart(tempCtx, {
                    type: 'line',
                    data: {
                        labels: Array.from({length: 24}, (_, i) => `${i}h`),
                        datasets: [{
                            label: 'Température (°C)',
                            data: Array.from({length: 24}, () => 25 + Math.random() * 10 - 2),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y.toFixed(1) + '°C';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { display: false },
                            x: { display: false }
                        }
                    }
                });
            }
            
            // Graphique d'humidité
            const humidityCtx = document.getElementById('humidityChart');
            if (humidityCtx) {
                humidityChart = new Chart(humidityCtx, {
                    type: 'line',
                    data: {
                        labels: Array.from({length: 24}, (_, i) => `${i}h`),
                        datasets: [{
                            label: 'Humidité (%)',
                            data: Array.from({length: 24}, () => 50 + Math.random() * 20 - 10),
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
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y.toFixed(0) + '%';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { display: false },
                            x: { display: false }
                        }
                    }
                });
            }
            
            // Graphique de pluviométrie
            const rainCtx = document.getElementById('rainChart');
            if (rainCtx) {
                rainChart = new Chart(rainCtx, {
                    type: 'bar',
                    data: {
                        labels: Array.from({length: 7}, (_, i) => `J-${6-i}`),
                        datasets: [{
                            label: 'Pluie (mm)',
                            data: Array.from({length: 7}, () => Math.random() * 15),
                            backgroundColor: '#8b5cf6',
                            borderColor: '#7c3aed',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y.toFixed(1) + 'mm';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { display: false },
                            x: { display: false }
                        }
                    }
                });
            }
        }

        // Simulation de mise à jour des données des capteurs
        function simulateSensorUpdates() {
            setInterval(() => {
                // Mettre à jour les graphiques
                if (tempChart) {
                    const tempData = tempChart.data.datasets[0].data;
                    tempData.shift();
                    tempData.push(25 + Math.random() * 10 - 2);
                    tempChart.update();
                }
                
                if (humidityChart) {
                    const humidityData = humidityChart.data.datasets[0].data;
                    humidityData.shift();
                    humidityData.push(50 + Math.random() * 20 - 10);
                    humidityChart.update();
                }
                
                // Mettre à jour les indicateurs
                const tempValueElements = document.querySelectorAll('.sensor-value');
                tempValueElements.forEach(el => {
                    if (el.textContent.includes('°C')) {
                        const currentTemp = parseFloat(el.textContent);
                        const newTemp = currentTemp + (Math.random() * 0.4 - 0.2);
                        el.textContent = newTemp.toFixed(1) + '°C';
                        
                        // Mettre à jour la classe en fonction de la valeur
                        if (newTemp > 30) {
                            el.classList.remove('sensor-good', 'sensor-warning');
                            el.classList.add('sensor-danger');
                        } else if (newTemp > 28) {
                            el.classList.remove('sensor-good', 'sensor-danger');
                            el.classList.add('sensor-warning');
                        } else {
                            el.classList.remove('sensor-warning', 'sensor-danger');
                            el.classList.add('sensor-good');
                        }
                    } else if (el.textContent.includes('%')) {
                        const currentHumidity = parseFloat(el.textContent);
                        const newHumidity = currentHumidity + (Math.random() * 6 - 3);
                        el.textContent = Math.round(newHumidity) + '%';
                        
                        // Mettre à jour la classe en fonction de la valeur
                        if (newHumidity < 40) {
                            el.classList.remove('sensor-good', 'sensor-warning');
                            el.classList.add('sensor-danger');
                        } else if (newHumidity < 50) {
                            el.classList.remove('sensor-good', 'sensor-danger');
                            el.classList.add('sensor-warning');
                        } else {
                            el.classList.remove('sensor-warning', 'sensor-danger');
                            el.classList.add('sensor-good');
                        }
                    }
                });
            }, 3000); // Mise à jour toutes les 3 secondes
        }

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser la carte principale
            initMap();
            
            // Initialiser les graphiques
            initSensorCharts();
            
            // Démarrer la simulation de mise à jour des capteurs
            simulateSensorUpdates();
            
            // Fermer le sidebar sur les petits écrans
            if (window.innerWidth < 1024) {
                toggleSidebar();
            }
        });
    </script>
</body>
</html>