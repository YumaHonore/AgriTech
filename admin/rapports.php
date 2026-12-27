<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroVision - Rapports</title>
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
        .report-card {
            border-left: 4px solid;
        }
        .report-card.pdf {
            border-left-color: #ef4444;
        }
        .report-card.excel {
            border-left-color: #10b981;
        }
        .report-card.word {
            border-left-color: #3b82f6;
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
                        <h1 class="text-xl font-bold">Gestion des Rapports</h1>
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
                                        <p class="text-sm font-medium text-gray-800">Nouveau rapport disponible</p>
                                        <p class="text-xs text-gray-500">Il y a 2 heures</p>
                                    </div>
                                    <div class="p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Rapport mensuel généré</p>
                                        <p class="text-xs text-gray-500">Hier</p>
                                    </div>
                                    <div class="p-3 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Votre export est prêt</p>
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

        <!-- Contenu de la page Rapports -->
        <div class="container mx-auto px-4 py-8">
            <!-- En-tête Rapports -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                        <i class="fas fa-file-alt text-green-600 mr-3"></i>Gestion des Rapports
                    </h2>
                    <p class="text-gray-600">Générez et consultez vos rapports agricoles</p>
                </div>
                <button onclick="showGenerateReportModal()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 flex items-center">
                    <i class="fas fa-plus mr-2"></i>Nouveau Rapport
                </button>
            </div>
            
            <!-- Filtres et recherche -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type de Rapport</label>
                        <select class="w-full p-2 border border-gray-300 rounded-lg">
                            <option value="">Tous les types</option>
                            <option value="yield">Rendement</option>
                            <option value="soil">Analyse de sol</option>
                            <option value="financial">Financier</option>
                            <option value="inspection">Inspection</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Période</label>
                        <select class="w-full p-2 border border-gray-300 rounded-lg">
                            <option value="">Toutes périodes</option>
                            <option value="week">Cette semaine</option>
                            <option value="month">Ce mois</option>
                            <option value="quarter">Ce trimestre</option>
                            <option value="year">Cette année</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Format</label>
                        <select class="w-full p-2 border border-gray-300 rounded-lg">
                            <option value="">Tous formats</option>
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                            <option value="word">Word</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                        <div class="relative">
                            <input type="text" placeholder="Rechercher..." class="w-full p-2 pl-10 border border-gray-300 rounded-lg">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Statistiques rapides -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">
                <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Rapports Générés</p>
                            <p class="text-xl md:text-2xl font-bold text-blue-600">142</p>
                            <p class="text-xs text-blue-600 flex items-center">
                                <i class="fas fa-arrow-up mr-1"></i> +12 ce mois
                            </p>
                        </div>
                        <i class="fas fa-file-alt text-2xl md:text-3xl text-blue-600 opacity-20"></i>
                    </div>
                </div>
                <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Espace Utilisé</p>
                            <p class="text-xl md:text-2xl font-bold text-purple-600">1.8 GB</p>
                            <p class="text-xs text-purple-600 flex items-center">
                                <i class="fas fa-database mr-1"></i> 65% de quota
                            </p>
                        </div>
                        <i class="fas fa-hdd text-2xl md:text-3xl text-purple-600 opacity-20"></i>
                    </div>
                </div>
                <div class="bg-white p-4 md:p-6 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Partages Récent</p>
                            <p class="text-xl md:text-2xl font-bold text-green-600">24</p>
                            <p class="text-xs text-green-600 flex items-center">
                                <i class="fas fa-share-alt mr-1"></i> 8 cette semaine
                            </p>
                        </div>
                        <i class="fas fa-share-square text-2xl md:text-3xl text-green-600 opacity-20"></i>
                    </div>
                </div>
            </div>
            
            <!-- Liste des rapports -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800">
                        <i class="fas fa-list text-green-600 mr-2"></i>Mes Rapports
                    </h3>
                    <div class="flex space-x-2">
                        <button class="bg-gray-200 text-gray-800 px-3 py-1 rounded hover:bg-gray-300 text-sm">
                            <i class="fas fa-sort mr-1"></i>Trier
                        </button>
                        <button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">
                            <i class="fas fa-filter mr-1"></i>Filtrer
                        </button>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taille</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Format</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <i class="fas fa-file-pdf text-red-500 text-xl mr-3"></i>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">Rapport Annuel 2023</div>
                                            <div class="text-sm text-gray-500">Analyse complète</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Financier</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">15 Jan 2024</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">4.2 MB</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">PDF</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-eye mr-1"></i>Voir
                                    </button>
                                    <button class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-download mr-1"></i>Télécharger
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <i class="fas fa-file-excel text-green-500 text-xl mr-3"></i>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">Rendements Mars 2024</div>
                                            <div class="text-sm text-gray-500">Données brutes</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Rendement</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">5 Avr 2024</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">1.8 MB</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Excel</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-eye mr-1"></i>Voir
                                    </button>
                                    <button class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-download mr-1"></i>Télécharger
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <i class="fas fa-file-word text-blue-500 text-xl mr-3"></i>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">Analyse Sols Q1</div>
                                            <div class="text-sm text-gray-500">Rapport détaillé</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Sol</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">10 Avr 2024</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">2.5 MB</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Word</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-eye mr-1"></i>Voir
                                    </button>
                                    <button class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-download mr-1"></i>Télécharger
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 flex justify-between items-center">
                    <div class="text-sm text-gray-600">
                        <span>3 rapports affichés sur 24</span>
                    </div>
                    <div class="flex space-x-2">
                        <button class="bg-white border border-gray-300 text-gray-700 px-3 py-1 rounded hover:bg-gray-50 text-sm">
                            Précédent
                        </button>
                        <button class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">
                            Suivant
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Rapports récents (vue carte) -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-8">
                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-clock text-purple-600 mr-2"></i>Rapports Récents
                </h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="report-card pdf bg-white rounded-lg shadow-md p-4 border-l-4 border-red-500">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h4 class="font-semibold">Rapport Financier</h4>
                                <p class="text-xs text-gray-500">Q1 2024</p>
                            </div>
                            <i class="fas fa-file-pdf text-red-500 text-xl"></i>
                        </div>
                        <div class="text-sm space-y-1">
                            <p class="flex items-center">
                                <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                <span>Généré: <span class="font-medium">15 Avr 2024</span></span>
                            </p>
                            <p class="flex items-center">
                                <i class="fas fa-ruler text-gray-400 mr-2"></i>
                                <span>Taille: <span class="font-medium">3.2 MB</span></span>
                            </p>
                        </div>
                        <div class="mt-3 flex space-x-2">
                            <button class="text-xs bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                <i class="fas fa-eye mr-1"></i>Voir
                            </button>
                            <button class="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                <i class="fas fa-download mr-1"></i>Télécharger
                            </button>
                        </div>
                    </div>
                    
                    <div class="report-card excel bg-white rounded-lg shadow-md p-4 border-l-4 border-green-500">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h4 class="font-semibold">Données Rendement</h4>
                                <p class="text-xs text-gray-500">Mars 2024</p>
                            </div>
                            <i class="fas fa-file-excel text-green-500 text-xl"></i>
                        </div>
                        <div class="text-sm space-y-1">
                            <p class="flex items-center">
                                <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                <span>Généré: <span class="font-medium">5 Avr 2024</span></span>
                            </p>
                            <p class="flex items-center">
                                <i class="fas fa-ruler text-gray-400 mr-2"></i>
                                <span>Taille: <span class="font-medium">1.8 MB</span></span>
                            </p>
                        </div>
                        <div class="mt-3 flex space-x-2">
                            <button class="text-xs bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                <i class="fas fa-eye mr-1"></i>Voir
                            </button>
                            <button class="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                <i class="fas fa-download mr-1"></i>Télécharger
                            </button>
                        </div>
                    </div>
                    
                    <div class="report-card word bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h4 class="font-semibold">Analyse Sols</h4>
                                <p class="text-xs text-gray-500">Q1 2024</p>
                            </div>
                            <i class="fas fa-file-word text-blue-500 text-xl"></i>
                        </div>
                        <div class="text-sm space-y-1">
                            <p class="flex items-center">
                                <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                <span>Généré: <span class="font-medium">10 Avr 2024</span></span>
                            </p>
                            <p class="flex items-center">
                                <i class="fas fa-ruler text-gray-400 mr-2"></i>
                                <span>Taille: <span class="font-medium">2.5 MB</span></span>
                            </p>
                        </div>
                        <div class="mt-3 flex space-x-2">
                            <button class="text-xs bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                <i class="fas fa-eye mr-1"></i>Voir
                            </button>
                            <button class="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                <i class="fas fa-download mr-1"></i>Télécharger
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Statistiques des rapports -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6">
                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-chart-pie text-yellow-600 mr-2"></i>Statistiques des Rapports
                </h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-medium text-gray-800 mb-2">Répartition par Type</h4>
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="reportTypeChart"></canvas>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800 mb-2">Activité Mensuelle</h4>
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="reportActivityChart"></canvas>
                        </div>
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

    <!-- Modal Génération Rapport -->
    <div id="generateReportModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Générer un Rapport</h3>
                    <button onclick="hideModal('generateReportModal')" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form id="reportForm">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type de Rapport</label>
                            <select class="w-full p-2 border border-gray-300 rounded-lg" required>
                                <option value="">Sélectionner...</option>
                                <option value="yield">Rendement Agricole</option>
                                <option value="soil">Analyse de Sol</option>
                                <option value="financial">Financier</option>
                                <option value="inspection">Inspection</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Période</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Début">
                                <input type="date" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Fin">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Format</label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="format" value="pdf" class="form-radio text-red-600" checked>
                                    <span class="ml-2">PDF</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="format" value="excel" class="form-radio text-green-600">
                                    <span class="ml-2">Excel</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="format" value="word" class="form-radio text-blue-600">
                                    <span class="ml-2">Word</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Options</label>
                            <div class="space-y-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" class="form-checkbox text-green-600">
                                    <span class="ml-2">Inclure les graphiques</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="checkbox" class="form-checkbox text-green-600">
                                    <span class="ml-2">Inclure les données brutes</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="checkbox" class="form-checkbox text-green-600" checked>
                                    <span class="ml-2">Envoyer par email</span>
                                                                    </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom du Rapport</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded-lg" placeholder="Ex: Rapport Q1 2024" required>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" onclick="hideModal('generateReportModal')" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">
                            Annuler
                        </button>
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                            <i class="fas fa-cog mr-2"></i>Générer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let isSidebarCollapsed = false;

        // Fonction pour afficher le modal de génération de rapport
        function showGenerateReportModal() {
            document.getElementById('generateReportModal').classList.remove('hidden');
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
            if (!e.target.closest('#generateReportModal') && !e.target.closest('[onclick="showGenerateReportModal()"]')) {
                hideModal('generateReportModal');
            }
        });

        // Gestion des modales
        function hideModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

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

        // Initialisation des graphiques
        function initReportTypeChart() {
            const ctx = document.getElementById('reportTypeChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Rendement', 'Sol', 'Financier', 'Inspection', 'Autre'],
                        datasets: [{
                            data: [35, 25, 20, 15, 5],
                            backgroundColor: [
                                '#3b82f6',
                                '#10b981',
                                '#f59e0b',
                                '#8b5cf6',
                                '#e5e7eb'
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

        function initReportActivityChart() {
            const ctx = document.getElementById('reportActivityChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun'],
                        datasets: [{
                            label: 'Rapports générés',
                            data: [12, 19, 15, 22, 18, 10],
                            backgroundColor: '#10b981',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Nombre de rapports'
                                }
                            }
                        }
                    }
                });
            }
        }

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            initReportTypeChart();
            initReportActivityChart();
            
            // Gestion du formulaire de génération de rapport
            document.getElementById('reportForm').addEventListener('submit', function(e) {
                e.preventDefault();
                hideModal('generateReportModal');
                
                // Simuler la génération du rapport
                Swal.fire({
                    title: 'Génération en cours',
                    html: 'Votre rapport est en cours de préparation...',
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                    willClose: () => {
                        // Afficher le message de succès
                        Swal.fire({
                            icon: 'success',
                            title: 'Rapport généré',
                            text: 'Votre rapport a été créé avec succès et est disponible dans votre espace',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            // Fermer le sidebar sur les petits écrans
            if (window.innerWidth < 1024) {
                toggleSidebar();
            }
        });
    </script>
    
    <!-- SweetAlert pour de belles alertes -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Raccourci pour SweetAlert
        const Swal = window.Swal;
    </script>
</body>
</html>