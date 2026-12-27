<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroGPS - Plateforme Agricole Intelligente</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.3/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.3/dist/leaflet.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        
        .user-interface {
            display: none;
        }
        
        .user-interface.active {
            display: block;
        }
        
        .section-content {
            display: none;
        }
        
        .section-content.active {
            display: block;
        }
        
        .sidebar-item {
            transition: all 0.2s ease;
        }
        
        .sidebar-item:hover {
            transform: translateX(5px);
        }
        
        .sidebar-item.active {
            background-color: #e5e7eb;
            border-left: 4px solid #1a5e3a;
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
        
        #farmMap {
            height: 400px;
            border-radius: 0.75rem;
            z-index: 0;
        }
        
        .mobile-nav {
            display: none;
        }
        
        .desktop-sidebar {
            display: block;
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .status-online {
            background-color: #10b981;
        }
        
        .status-offline {
            background-color: #ef4444;
        }
        
        .status-busy {
            background-color: #f59e0b;
        }
        
        .chart-container {
            position: relative;
            height: 350px;
        }
        
        .data-table {
            max-height: 500px;
            overflow-y: auto;
        }
        
        .metric-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e2e8f0;
        }
        
        .activity-timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            height: 100%;
            width: 2px;
            background: linear-gradient(to bottom, #3b82f6, #10b981);
        }
        
        .timeline-item {
            position: relative;
            padding-left: 40px;
        }
        
        .timeline-dot {
            position: absolute;
            left: 9px;
            top: 8px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #ffffff;
        }
        
        @media (max-width: 1024px) {
            .desktop-sidebar {
                display: none;
            }
            
            .mobile-nav {
                display: block;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: white;
                border-top: 1px solid #e5e7eb;
                z-index: 50;
                padding: 8px 0;
            }
            
            .main-content {
                margin-left: 0;
                padding-bottom: 80px;
            }
            
            .main-content-collapsed {
                margin-left: 0;
            }
            
            .chart-container {
                height: 250px;
            }
            
            #farmMap {
                height: 300px;
            }
        }
        
        @media (max-width: 640px) {
            .mobile-stack {
                flex-direction: column;
            }
            
            .mobile-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .loader {
            border: 4px solid #f3f4f6;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }
        
        .progress-bar {
            transition: width 0.3s ease;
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
            <div class="px-4 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <button onclick="toggleSidebar()" class="mr-4 text-white focus:outline-none lg:hidden">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-xl font-bold" id="page-title">Tableau de Bord</h1>
                            <p class="text-sm text-green-100" id="page-subtitle">Gestion Intelligente des Exploitations</p>
                        </div>
                    </div>
                    <div class="flex space-x-4 items-center">
                        <!-- Search -->
                        <div class="hidden md:block relative">
                            <input type="text" placeholder="Rechercher..." class="bg-white bg-opacity-20 text-white placeholder-green-100 px-4 py-2 rounded-lg border border-white border-opacity-30 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50">
                            <i class="fas fa-search absolute right-3 top-3 text-green-100"></i>
                        </div>
                        
                        <!-- Notifications -->
                        <div class="relative">
                            <button onclick="showNotificationPanel()" class="p-2 rounded-full hover:bg-white hover:bg-opacity-20 relative">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="notification-dot"></span>
                            </button>
                            <div id="notificationPanel" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl z-50 border border-gray-200">
                                <div class="p-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                                    <div class="flex justify-between items-center">
                                        <h3 class="font-semibold text-gray-800">Notifications</h3>
                                        <span class="text-sm text-gray-500">3 non lues</span>
                                    </div>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    <div class="p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 mt-1">
                                                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                                                    <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <p class="text-sm font-medium text-gray-800">Alerte météo critique</p>
                                                <p class="text-xs text-gray-600 mt-1">Fortes pluies prévues dans la région de Kinshasa</p>
                                                <p class="text-xs text-gray-500 mt-1">Il y a 15 minutes</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 mt-1">
                                                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                                    <i class="fas fa-user-plus text-green-600 text-sm"></i>
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <p class="text-sm font-medium text-gray-800">Nouvel agriculteur</p>
                                                <p class="text-xs text-gray-600 mt-1">Jean Kabila s'est inscrit sur la plateforme</p>
                                                <p class="text-xs text-gray-500 mt-1">Il y a 2 heures</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-3 hover:bg-gray-50 cursor-pointer">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 mt-1">
                                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                    <i class="fas fa-chart-line text-blue-600 text-sm"></i>
                                                </div>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <p class="text-sm font-medium text-gray-800">Rapport mensuel disponible</p>
                                                <p class="text-xs text-gray-600 mt-1">Le rapport de rendement d'avril est prêt</p>
                                                <p class="text-xs text-gray-500 mt-1">Hier</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-3 bg-gray-50 rounded-b-lg text-center">
                                    <a href="#" class="text-sm text-blue-600 hover:underline">Voir toutes les notifications</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="relative">
                            <button onclick="showUserMenu()" class="flex items-center space-x-2 bg-white bg-opacity-20 px-3 py-1 rounded-full hover:bg-opacity-30">
                                <div class="w-8 h-8 rounded-full bg-green-200 flex items-center justify-center">
                                    <i class="fas fa-user text-green-800"></i>
                                </div>
                                <span class="hidden md:inline" id="header-username">Admin</span>
                                <i class="fas fa-chevron-down text-xs ml-1"></i>
                            </button>
                            <div id="userMenu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl z-50 border border-gray-200">
                                <div class="p-4 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-full bg-green-200 flex items-center justify-center">
                                            <i class="fas fa-user text-green-800"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-800">Administrateur</p>
                                            <p class="text-sm text-gray-500">admin@gps.cd</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="py-2">
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" onclick="switchInterface('admin')">
                                        <i class="fas fa-user-shield mr-3 text-red-600"></i>Interface Administrateur
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" onclick="switchInterface('inspector')">
                                        <i class="fas fa-clipboard-check mr-3 text-blue-600"></i>Interface Inspecteur
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" onclick="switchInterface('farmer')">
                                        <i class="fas fa-leaf mr-3 text-green-600"></i>Interface Agriculteur
                                    </a>
                                    <div class="border-t border-gray-200 my-2"></div>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-user-cog mr-3 text-gray-600"></i>Mon Profil
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-cog mr-3 text-gray-600"></i>Paramètres
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-question-circle mr-3 text-gray-600"></i>Aide
                                    </a>
                                    <div class="border-t border-gray-200 my-2"></div>
                                    <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt mr-3"></i>Déconnexion
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Interface Administrateur -->
        <div id="admin-interface" class="user-interface active">
            <!-- Dashboard Admin -->
            <div id="admin-dashboard" class="section-content active fade-in">
                <div class="container mx-auto px-4 py-8">
                    <!-- Welcome Section -->
                    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-xl p-6 mb-8 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl md:text-3xl font-bold mb-2">
                                    Bonjour, Administrateur! 👋
                                </h2>
                                <p class="text-green-100">Voici un aperçu de votre plateforme agricole aujourd'hui</p>
                            </div>
                            <div class="hidden md:block">
                                <div class="text-right">
                                    <p class="text-sm text-green-100">Dernière connexion</p>
                                    <p class="font-semibold" id="last-login">Aujourd'hui à 08:45</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Metrics -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="metric-card p-6 rounded-xl shadow-md card-hover">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Utilisateurs Actifs</p>
                                    <p class="text-2xl font-bold text-blue-600">152</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-arrow-up text-green-500 text-sm mr-1"></i>
                                        <span class="text-green-500 text-sm font-medium">+12%</span>
                                        <span class="text-gray-500 text-sm ml-1">ce mois</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-users text-blue-600 text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="metric-card p-6 rounded-xl shadow-md card-hover">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Exploitations</p>
                                    <p class="text-2xl font-bold text-green-600">87</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-arrow-up text-green-500 text-sm mr-1"></i>
                                        <span class="text-green-500 text-sm font-medium">+8%</span>
                                        <span class="text-gray-500 text-sm ml-1">ce trimestre</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-tractor text-green-600 text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="metric-card p-6 rounded-xl shadow-md card-hover">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Rendement Moyen</p>
                                    <p class="text-2xl font-bold text-purple-600">3.2 t/ha</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-arrow-up text-green-500 text-sm mr-1"></i>
                                        <span class="text-green-500 text-sm font-medium">+15%</span>
                                        <span class="text-gray-500 text-sm ml-1">vs 2023</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="metric-card p-6 rounded-xl shadow-md card-hover">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm font-medium">Alertes Actives</p>
                                    <p class="text-2xl font-bold text-red-600">5</p>
                                    <div class="flex items-center mt-2">
                                        <i class="fas fa-exclamation-triangle text-red-500 text-sm mr-1"></i>
                                        <span class="text-red-500 text-sm font-medium">2 urgentes</span>
                                    </div>
                                </div>
                                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-bell text-red-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Actions Rapides</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <button onclick="showAddUserModal()" class="flex flex-col items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                <i class="fas fa-user-plus text-2xl text-blue-600 mb-2"></i>
                                <span class="text-sm font-medium text-blue-800">Ajouter Utilisateur</span>
                            </button>
                            <button onclick="showSection('admin', 'farms', document.querySelector('[onclick*=\"farms\"]'))" class="flex flex-col items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition-colors">
                                <i class="fas fa-map-plus text-2xl text-green-600 mb-2"></i>
                                <span class="text-sm font-medium text-green-800">Nouvelle Exploitation</span>
                            </button>
                            <button onclick="generateReport('general')" class="flex flex-col items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors">
                                <i class="fas fa-file-export text-2xl text-purple-600 mb-2"></i>
                                <span class="text-sm font-medium text-purple-800">Générer Rapport</span>
                            </button>
                            <button onclick="showSection('admin', 'settings', document.querySelector('[onclick*=\"settings\"]'))" class="flex flex-col items-center p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                                <i class="fas fa-cog text-2xl text-gray-600 mb-2"></i>
                                <span class="text-sm font-medium text-gray-800">Paramètres</span>
                            </button>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <!-- User Growth Chart -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-bold text-gray-800">Croissance des Utilisateurs</h3>
                                <div class="flex space-x-2">
                                    <button class="text-xs px-3 py-1 bg-blue-100 text-blue-800 rounded-full">7J</button>
                                    <button class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">30J</button>
                                    <button class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">3M</button>
                                </div>
                            </div>
                            <div class="chart-container">
                                <canvas id="userGrowthChart"></canvas>
                            </div>
                        </div>

                        <!-- Farm Distribution Chart -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Répartition des Exploitations</h3>
                            <div class="chart-container">
                                <canvas id="farmDistributionChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Timeline -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Activité Récente</h3>
                            <div class="activity-timeline relative">
                                <div class="timeline-item mb-6">
                                    <div class="timeline-dot bg-green-500"></div>
                                    <div class="bg-green-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-medium text-gray-800">Nouvel agriculteur enregistré</p>
                                                <p class="text-sm text-gray-600 mt-1">Jean Kabila a rejoint la plateforme avec une exploitation de 5.2 ha</p>
                                                <div class="flex items-center mt-2">
                                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Nouveau</span>
                                                    <span class="text-xs text-gray-500 ml-2">Kinshasa, Nsele</span>
                                                </div>
                                            </div>
                                            <span class="text-xs text-gray-500">Il y a 2h</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-item mb-6">
                                    <div class="timeline-dot bg-blue-500"></div>
                                    <div class="bg-blue-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-medium text-gray-800">Inspection complétée</p>
                                                <p class="text-sm text-gray-600 mt-1">Marie Tshisekedi a finalisé l'inspection de 3 exploitations</p>
                                                <div class="flex items-center mt-2">
                                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Inspection</span>
                                                    <span class="text-xs text-gray-500 ml-2">Kasaï, Kananga</span>
                                                </div>
                                            </div>
                                            <span class="text-xs text-gray-500">Il y a 4h</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-item mb-6">
                                    <div class="timeline-dot bg-yellow-500"></div>
                                    <div class="bg-yellow-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-medium text-gray-800">Alerte météo émise</p>
                                                <p class="text-sm text-gray-600 mt-1">Fortes pluies prévues dans 3 régions, 12 agriculteurs notifiés</p>
                                                <div class="flex items-center mt-2">
                                                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Météo</span>
                                                    <span class="text-xs text-gray-500 ml-2">Multiple régions</span>
                                                </div>
                                            </div>
                                            <span class="text-xs text-gray-500">Il y a 6h</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-dot bg-purple-500"></div>
                                    <div class="bg-purple-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-medium text-gray-800">Rapport mensuel généré</p>
                                                <p class="text-sm text-gray-600 mt-1">Rapport de rendement d'avril disponible avec analyse prédictive</p>
                                                <div class="flex items-center mt-2">
                                                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">Rapport</span>
                                                    <button class="text-xs text-purple-600 hover:underline ml-2">Télécharger</button>
                                                </div>
                                            </div>
                                            <span class="text-xs text-gray-500">Hier</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- System Status -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">État du Système</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                        <span class="font-medium text-gray-800">Serveurs</span>
                                    </div>
                                    <span class="text-sm text-green-600 font-medium">En ligne</span>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                        <span class="font-medium text-gray-800">Base de données</span>
                                    </div>
                                    <span class="text-sm text-green-600 font-medium">Opérationnelle</span>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                        <span class="font-medium text-gray-800">API Météo</span>
                                    </div>
                                    <span class="text-sm text-green-600 font-medium">Connectée</span>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                        <span class="font-medium text-gray-800">Capteurs IoT</span>
                                    </div>
                                    <span class="text-sm text-yellow-600 font-medium">87/92 actifs</span>
                                </div>

                                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                                    <h4 class="font-medium text-gray-800 mb-2">Performance</h4>
                                    <div class="space-y-2">
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">CPU</span>
                                            <span class="font-medium">45%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: 45%"></div>
                                        </div>
                                        
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">Mémoire</span>
                                            <span class="font-medium">62%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: 62%"></div>
                                        </div>
                                        
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-600">Stockage</span>
                                            <span class="font-medium">34%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-purple-600 h-2 rounded-full" style="width: 34%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gestion des Utilisateurs -->
            <div id="admin-users" class="section-content">
                <div class="container mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Gestion des Utilisateurs</h2>
                            <p class="text-gray-600">Gérez tous les utilisateurs de votre plateforme</p>
                        </div>
                        <div class="flex space-x-3 mt-4 md:mt-0">
                            <button onclick="exportUsers()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                                <i class="fas fa-download mr-2"></i>Exporter
                            </button>
                            <button onclick="showAddUserModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                                <i class="fas fa-plus mr-2"></i>Ajouter Utilisateur
                            </button>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-users text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Total Utilisateurs</p>
                                    <p class="text-2xl font-bold text-gray-800">152</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-leaf text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Agriculteurs</p>
                                    <p class="text-2xl font-bold text-gray-800">98</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-clipboard-check text-yellow-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Inspecteurs</p>
                                    <p class="text-2xl font-bold text-gray-800">24</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-user-shield text-red-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Administrateurs</p>
                                    <p class="text-2xl font-bold text-gray-800">30</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters and Search -->
                    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Rechercher</label>
                                <div class="relative">
                                    <input type="text" id="userSearch" placeholder="Nom, email, téléphone..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Rôle</label>
                                <select id="roleFilter" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Tous les rôles</option>
                                    <option value="admin">Administrateur</option>
                                    <option value="inspector">Inspecteur</option>
                                    <option value="farmer">Agriculteur</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                                <select id="statusFilter" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Tous les statuts</option>
                                    <option value="active">Actif</option>
                                    <option value="inactive">Inactif</option>
                                    <option value="pending">En attente</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Province</label>
                                <select id="provinceFilter" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Toutes les provinces</option>
                                    <option value="kinshasa">Kinshasa</option>
                                    <option value="kongo-central">Kongo Central</option>
                                    <option value="kwilu">Kwilu</option>
                                    <option value="nord-kivu">Nord-Kivu</option>
                                    <option value="sud-kivu">Sud-Kivu</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="flex space-x-3 mt-4">
                            <button onclick="applyUserFilters()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <i class="fas fa-filter mr-2"></i>Appliquer les filtres
                            </button>
                            <button onclick="clearUserFilters()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                <i class="fas fa-times mr-2"></i>Effacer
                            </button>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="bg-white rounded-xl shadow-md">
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-800">Liste des Utilisateurs</h3>
                                <div class="flex items-center space-x-4">
                                    <span class="text-sm text-gray-500" id="userCount">152 utilisateurs trouvés</span>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-500">Afficher:</span>
                                        <select id="usersPerPage" class="text-sm border border-gray-300 rounded px-2 py-1">
                                            <option value="10">10</option>
                                            <option value="25" selected>25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <input type="checkbox" id="selectAll" class="rounded border-gray-300">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortUsers('name')">
                                            Utilisateur
                                            <i class="fas fa-sort ml-1"></i>
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortUsers('role')">
                                            Rôle
                                            <i class="fas fa-sort ml-1"></i>
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortUsers('location')">
                                            Localisation
                                            <i class="fas fa-sort ml-1"></i>
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortUsers('lastActive')">
                                            Dernière Activité
                                            <i class="fas fa-sort ml-1"></i>
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Statut
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="usersTableBody">
                                    <!-- Dynamic content will be populated here -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="px-6 py-4 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500">
                                    Affichage de <span id="showingFrom">1</span> à <span id="showingTo">25</span> sur <span id="totalUsers">152</span> utilisateurs
                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="previousPage()" class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50" id="prevBtn">
                                        <i class="fas fa-chevron-left mr-1"></i>Précédent
                                    </button>
                                    <div class="flex space-x-1" id="paginationNumbers">
                                        <!-- Pagination numbers will be populated here -->
                                    </div>
                                    <button onclick="nextPage()" class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50" id="nextBtn">
                                        Suivant<i class="fas fa-chevron-right ml-1"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gestion des Exploitations -->
            <div id="admin-farms" class="section-content">
                <div class="container mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Gestion des Exploitations</h2>
                            <p class="text-gray-600">Surveillez et gérez toutes les exploitations agricoles</p>
                        </div>
                        <div class="flex space-x-3 mt-4 md:mt-0">
                            <button onclick="showMapView()" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 flex items-center">
                                <i class="fas fa-map mr-2"></i>Vue Carte
                            </button>
                            <button onclick="showAddFarmModal()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                                <i class="fas fa-plus mr-2"></i>Nouvelle Exploitation
                            </button>
                        </div>
                    </div>

                    <!-- Farm Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-tractor text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Total Exploitations</p>
                                    <p class="text-2xl font-bold text-gray-800">87</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-ruler-combined text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Superficie Totale</p>
                                    <p class="text-2xl font-bold text-gray-800">2,847 ha</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-seedling text-yellow-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Rendement Moyen</p>
                                    <p class="text-2xl font-bold text-gray-800">3.2 t/ha</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-satellite-dish text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-sm">Connectées IoT</p>
                                    <p class="text-2xl font-bold text-gray-800">34</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Map Section -->
                    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Cartographie des Exploitations</h3>
                            <div class="flex space-x-2">
                                <button id="satelliteBtn" class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                                    <i class="fas fa-satellite mr-1"></i>Satellite
                                </button>
                                <button id="terrainBtn" class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                    <i class="fas fa-mountain mr-1"></i>Terrain
                                </button>
                                <button id="cropBtn" class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                    <i class="fas fa-leaf mr-1"></i>Cultures
                                </button>
                            </div>
                        </div>
                        <div id="farmMap"></div>
                        <div class="mt-4 flex justify-between items-center text-sm text-gray-600">
                            <span>87 exploitations répertoriées</span>
                            <span>Dernière mise à jour: Aujourd'hui 14:30</span>
                        </div>
                    </div>

                    <!-- Farms List -->
                    <div class="bg-white rounded-xl shadow-md">
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Liste des Exploitations</h3>
                                <div class="flex space-x-3">
                                    <div class="relative">
                                        <input type="text" placeholder="Rechercher une exploitation..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                                    </div>
                                    <select class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option>Toutes les cultures</option>
                                        <option>Maïs</option>
                                        <option>Manioc</option>
                                        <option>Haricot</option>
                                        <option>Arachide</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Exploitation</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Propriétaire</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Localisation</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Superficie</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cultures</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rendement</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="farmsTableBody">
                                    <!-- Dynamic content will be populated here -->
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-4 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500">
                                    Affichage de 1 à 10 sur 87 exploitations
                                </div>
                                <div class="flex space-x-2">
                                    <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                        Précédent
                                    </button>
                                    <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded">1</button>
                                    <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">2</button>
                                    <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">3</button>
                                    <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                        Suivant
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Section -->
            <div id="admin-analytics" class="section-content">
                <div class="container mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Analytics & Insights</h2>
                            <p class="text-gray-600">Analyses approfondies et tendances de votre plateforme</p>
                        </div>
                        <div class="flex space-x-3 mt-4 md:mt-0">
                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option>7 derniers jours</option>
                                <option>30 derniers jours</option>
                                <option>3 derniers mois</option>
                                <option>12 derniers mois</option>
                            </select>
                            <button onclick="exportAnalytics()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                                <i class="fas fa-download mr-2"></i>Exporter
                            </button>
                        </div>
                    </div>

                    <!-- Performance Metrics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-xl text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-blue-100 text-sm">Croissance Utilisateurs</p>
                                    <p class="text-2xl font-bold">+24%</p>
                                    <p class="text-blue-100 text-sm mt-1">vs mois précédent</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-chart-line text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-xl text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-green-100 text-sm">Rendement Moyen</p>
                                    <p class="text-2xl font-bold">3.2 t/ha</p>
                                    <p class="text-green-100 text-sm mt-1">+0.4 vs 2023</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-seedling text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-xl text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-100 text-sm">Engagement Plateforme</p>
                                    <p class="text-2xl font-bold">87%</p>
                                    <p class="text-purple-100 text-sm mt-1">Utilisateurs actifs</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-users text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 rounded-xl text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-orange-100 text-sm">Revenus Générés</p>
                                    <p class="text-2xl font-bold">$847K</p>
                                    <p class="text-orange-100 text-sm mt-1">Valeur ajoutée</p>
                                </div>
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-dollar-sign text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <!-- Revenue Trend -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-800">Tendance des Revenus</h3>
                                <div class="flex space-x-2">
                                    <button class="text-xs px-3 py-1 bg-blue-100 text-blue-800 rounded-full">Mensuel</button>
                                    <button class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">Annuel</button>
                                </div>
                            </div>
                            <div class="chart-container">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>

                        <!-- User Engagement -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Engagement des Utilisateurs</h3>
                            <div class="chart-container">
                                <canvas id="engagementChart"></canvas>
                            </div>
                        </div>

                        <!-- Crop Performance -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Performance des Cultures</h3>
                            <div class="chart-container">
                                <canvas id="cropPerformanceChart"></canvas>
                            </div>
                        </div>

                        <!-- Regional Distribution -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Distribution Régionale</h3>
                            <div class="chart-container">
                                <canvas id="regionalChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Analytics Table -->
                    <div class="bg-white rounded-xl shadow-md">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Analyse Détaillée par Province</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Province</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateurs</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Exploitations</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Superficie (ha)</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rendement Moyen</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Croissance</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                    <i class="fas fa-map-marker-alt text-blue-600"></i>
                                                </div>
                                                <span class="font-medium text-gray-800">Kinshasa</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">48</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">23</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">847</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">3.4 t/ha</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                +18%
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3">Détails</button>
                                            <button class="text-green-600 hover:text-green-900">Contact</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                                    <i class="fas fa-map-marker-alt text-green-600"></i>
                                                </div>
                                                <span class="font-medium text-gray-800">Kongo Central</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">32</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">18</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">634</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">3.1 t/ha</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                +12%
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3">Détails</button>
                                            <button class="text-green-600 hover:text-green-900">Contact</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                                                    <i class="fas fa-map-marker-alt text-yellow-600"></i>
                                                </div>
                                                <span class="font-medium text-gray-800">Nord-Kivu</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">28</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">15</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">512</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">2.9 t/ha</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                +5%
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3">Détails</button>
                                            <button class="text-green-600 hover:text-green-900">Contact</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reports Section -->
            <div id="admin-reports" class="section-content">
                <div class="container mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Rapports et Exports</h2>
                            <p class="text-gray-600">Générez et téléchargez des rapports détaillés</p>
                        </div>
                        <button onclick="scheduleReport()" class="mt-4 md:mt-0 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                            <i class="fas fa-clock mr-2"></i>Programmer un Rapport
                        </button>
                    </div>

                    <!-- Quick Reports -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-users text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">Rapport Utilisateurs</h3>
                                    <p class="text-sm text-gray-600">Activités et statistiques</p>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Exportez les données complètes des utilisateurs avec leurs activités et performances.</p>
                            <div class="flex space-x-2">
                                <button onclick="generateReport('users', 'excel')" class="flex-1 px-3 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                    <i class="fas fa-file-excel mr-1"></i>Excel
                                </button>
                                <button onclick="generateReport('users', 'pdf')" class="flex-1 px-3 py-2 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                    <i class="fas fa-file-pdf mr-1"></i>PDF
                                </button>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-tractor text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">Rapport Exploitations</h3>
                                    <p class="text-sm text-gray-600">Rendements et cultures</p>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Données détaillées sur les exploitations, rendements et types de cultures par région.</p>
                            <div class="flex space-x-2">
                                <button onclick="generateReport('farms', 'excel')" class="flex-1 px-3 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                    <i class="fas fa-file-excel mr-1"></i>Excel
                                </button>
                                <button onclick="generateReport('farms', 'pdf')" class="flex-1 px-3 py-2 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                    <i class="fas fa-file-pdf mr-1"></i>PDF
                                </button>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">Rapport Financier</h3>
                                    <p class="text-sm text-gray-600">Revenus et coûts</p>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mb-4">Analyse financière complète avec revenus, coûts et projections de croissance.</p>
                            <div class="flex space-x-2">
                                <button onclick="generateReport('financial', 'excel')" class="flex-1 px-3 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                    <i class="fas fa-file-excel mr-1"></i>Excel
                                </button>
                                <button onclick="generateReport('financial', 'pdf')" class="flex-1 px-3 py-2 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                    <i class="fas fa-file-pdf mr-1"></i>PDF
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Report Builder -->
                    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6">Générateur de Rapport Personnalisé</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Type de Données</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded border-gray-300 text-blue-600" checked>
                                        <span class="ml-2 text-sm text-gray-700">Utilisateurs</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                                        <span class="ml-2 text-sm text-gray-700">Exploitations</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                                        <span class="ml-2 text-sm text-gray-700">Rendements</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                                        <span class="ml-2 text-sm text-gray-700">Inspections</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                                        <span class="ml-2 text-sm text-gray-700">Alertes</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent mb-4">
                                    <option>7 derniers jours</option>
                                    <option>30 derniers jours</option>
                                    <option>3 derniers mois</option>
                                    <option>6 derniers mois</option>
                                    <option>12 derniers mois</option>
                                    <option>Personnalisé</option>
                                </select>

                                <label class="block text-sm font-medium text-gray-700 mb-2">Région</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option>Toutes les régions</option>
                                    <option>Kinshasa</option>
                                    <option>Kongo Central</option>
                                    <option>Kwilu</option>
                                    <option>Nord-Kivu</option>
                                    <option>Sud-Kivu</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Format de Sortie</label>
                                <div class="space-y-2 mb-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="format" value="excel" class="border-gray-300 text-blue-600" checked>
                                        <span class="ml-2 text-sm text-gray-700">Excel (.xlsx)</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="format" value="pdf" class="border-gray-300 text-blue-600">
                                        <span class="ml-2 text-sm text-gray-700">PDF</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="format" value="csv" class="border-gray-300 text-blue-600">
                                        <span class="ml-2 text-sm text-gray-700">CSV</span>
                                    </label>
                                </div>

                                <button onclick="generateCustomReport()" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    <i class="fas fa-download mr-2"></i>Générer Rapport
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Reports -->
                    <div class="bg-white rounded-xl shadow-md">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Rapports Récents</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom du Rapport</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de Création</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taille</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <i class="fas fa-file-excel text-green-600 mr-3"></i>
                                                <span class="font-medium text-gray-800">Rapport Utilisateurs Mai 2024</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Utilisateurs
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">15 Mai 2024, 14:30</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">2.4 MB</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Prêt
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3">Télécharger</button>
                                            <button class="text-red-600 hover:text-red-900">Supprimer</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <i class="fas fa-file-pdf text-red-600 mr-3"></i>
                                                <span class="font-medium text-gray-800">Analyse Rendements Q1 2024</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Exploitations
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">12 Mai 2024, 09:15</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">1.8 MB</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Prêt
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900 mr-3">Télécharger</button>
                                            <button class="text-red-600 hover:text-red-900">Supprimer</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <i class="fas fa-file-excel text-green-600 mr-3"></i>
                                                <span class="font-medium text-gray-800">Rapport Financier Avril 2024</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                Financier
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">08 Mai 2024, 16:45</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">3.2 MB</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                En cours
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button class="text-gray-400 cursor-not-allowed mr-3">Télécharger</button>
                                            <button class="text-red-600 hover:text-red-900">Annuler</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monitoring IoT Section -->
            <div id="admin-monitoring" class="section-content">
                <div class="container mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Monitoring IoT en Temps Réel</h2>
                            <p class="text-gray-600">Surveillance des capteurs et équipements connectés</p>
                        </div>
                        <div class="flex space-x-3 mt-4 md:mt-0">
                            <div class="flex items-center space-x-2 text-sm">
                                <div class="w-3 h-3 bg-green-500 rounded-full pulse-animation"></div>
                                <span class="text-gray-600">Temps réel</span>
                            </div>
                            <button onclick="exportSensorData()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                                <i class="fas fa-download mr-2"></i>Exporter Données
                            </button>
                        </div>
                    </div>

                    <!-- System Overview -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Capteurs Actifs</p>
                                    <p class="text-2xl font-bold text-green-600">92</p>
                                    <p class="text-xs text-green-600 mt-1">87 en ligne</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-satellite-dish text-green-600 text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Stations Météo</p>
                                    <p class="text-2xl font-bold text-blue-600">24</p>
                                    <p class="text-xs text-blue-600 mt-1">Toutes opérationnelles</p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-cloud-sun text-blue-600 text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Alertes Actives</p>
                                    <p class="text-2xl font-bold text-yellow-600">3</p>
                                    <p class="text-xs text-yellow-600 mt-1">1 critique</p>
                                </div>
                                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Données/Heure</p>
                                    <p class="text-2xl font-bold text-purple-600">15.2K</p>
                                    <p class="text-xs text-purple-600 mt-1">Points de données</p>
                                </div>
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-database text-purple-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Real-time Monitoring Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                        <!-- Live Sensor Data -->
                        <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-800">Données des Capteurs en Temps Réel</h3>
                                <div class="flex space-x-2">
                                    <button class="text-xs px-3 py-1 bg-blue-100 text-blue-800 rounded-full">Tout</button>
                                    <button class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">Sol</button>
                                    <button class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">Météo</button>
                                </div>
                            </div>
                            <div class="chart-container">
                                <canvas id="realTimeSensorChart"></canvas>
                            </div>
                        </div>

                        <!-- Sensor Status -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">État des Capteurs</h3>
                            <div class="space-y-4" style="max-height: 350px; overflow-y: auto;">
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">Capteur Sol #001</p>
                                            <p class="text-xs text-gray-600">Kinshasa, Zone A</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">62%</p>
                                        <p class="text-xs text-gray-500">Humidité</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">Station Météo #12</p>
                                            <p class="text-xs text-gray-600">Kongo Central</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">28°C</p>
                                        <p class="text-xs text-gray-500">Température</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">Capteur Sol #045</p>
                                            <p class="text-xs text-gray-600">Nord-Kivu, Zone C</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">35%</p>
                                        <p class="text-xs text-gray-500">Batterie Faible</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">Capteur pH #023</p>
                                            <p class="text-xs text-gray-600">Kwilu, Zone B</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">Offline</p>
                                        <p class="text-xs text-gray-500">Depuis 2h</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                        <div>
                                            <p class="font-medium text-gray-800">Pluviomètre #08</p>
                                            <p class="text-xs text-gray-600">Sud-Kivu</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-800">12mm</p>
                                        <p class="text-xs text-gray-500">Aujourd'hui</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Sensor Management -->
                    <div class="bg-white rounded-xl shadow-md">
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 md:mb-0">Gestion Détaillée des Capteurs</h3>
                                <div class="flex space-x-3">
                                    <select class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option>Toutes les régions</option>
                                        <option>Kinshasa</option>
                                        <option>Kongo Central</option>
                                        <option>Nord-Kivu</option>
                                        <option>Sud-Kivu</option>
                                    </select>
                                    <select class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option>Tous les types</option>
                                        <option>Capteur de sol</option>
                                        <option>Station météo</option>
                                        <option>pH-mètre</option>
                                        <option>Pluviomètre</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capteur</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Localisation</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dernière Mesure</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batterie</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="sensorsTableBody">
                                    <!-- Dynamic content will be populated here -->
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-4 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500">
                                    92 capteurs au total
                                </div>
                                <div class="flex space-x-2">
                                    <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                        Maintenance
                                    </button>
                                    <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                                        Configurer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alertes Section -->
            <div id="admin-alerts" class="section-content">
                <div class="container mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Centre d'Alertes</h2>
                            <p class="text-gray-600">Gérez toutes les alertes et notifications système</p>
                        </div>
                        <div class="flex space-x-3 mt-4 md:mt-0">
                            <button onclick="createCustomAlert()" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 flex items-center">
                                <i class="fas fa-plus mr-2"></i>Nouvelle Alerte
                            </button>
                            <button onclick="manageAlertRules()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                                <i class="fas fa-cog mr-2"></i>Règles d'Alerte
                            </button>
                        </div>
                    </div>

                    <!-- Alert Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-red-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Alertes Critiques</p>
                                    <p class="text-2xl font-bold text-red-600">2</p>
                                    <p class="text-xs text-red-600 mt-1">Nécessitent une action</p>
                                </div>
                                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Alertes Importantes</p>
                                    <p class="text-2xl font-bold text-yellow-600">8</p>
                                    <p class="text-xs text-yellow-600 mt-1">À surveiller</p>
                                </div>
                                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-exclamation text-yellow-600 text-xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-500">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-500 text-sm">Informatives</p>
                                    <p class="text-2xl font-bold text-blue-600">23</p>
                                                                        <p class="text-xs text-blue-600 mt-1">Notifications système</p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alertes Actives -->
                    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800">Alertes Actives</h3>
                            <div class="flex space-x-2">
                                <button class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-full">Toutes</button>
                                <button class="text-xs px-3 py-1 bg-red-100 text-red-800 rounded-full">Critiques</button>
                                <button class="text-xs px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full">Avertissements</button>
                                <button class="text-xs px-3 py-1 bg-blue-100 text-blue-800 rounded-full">Informations</button>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <!-- Alerte Critique -->
                            <div class="p-4 border-l-4 border-red-500 bg-red-50 rounded-lg">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="flex items-center mb-1">
                                            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                                            <p class="font-medium text-gray-800">Température critique détectée</p>
                                        </div>
                                        <p class="text-sm text-gray-600">Capteur #23 à Kinshasa a enregistré une température de 38°C</p>
                                        <div class="flex items-center mt-2">
                                            <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded">Urgent</span>
                                            <span class="text-xs text-gray-500 ml-2">Capteur IoT • Il y a 15 min</span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button onclick="resolveAlert(1)" class="text-xs px-3 py-1 bg-green-100 text-green-800 rounded hover:bg-green-200">
                                            <i class="fas fa-check mr-1"></i>Résoudre
                                        </button>
                                        <button onclick="viewAlertDetails(1)" class="text-xs px-3 py-1 bg-blue-100 text-blue-800 rounded hover:bg-blue-200">
                                            <i class="fas fa-eye mr-1"></i>Détails
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Alerte Avertissement -->
                            <div class="p-4 border-l-4 border-yellow-500 bg-yellow-50 rounded-lg">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="flex items-center mb-1">
                                            <i class="fas fa-exclamation text-yellow-500 mr-2"></i>
                                            <p class="font-medium text-gray-800">Humidité du sol faible</p>
                                        </div>
                                        <p class="text-sm text-gray-600">Capteur #45 à Nord-Kivu montre 25% d'humidité depuis 2 heures</p>
                                        <div class="flex items-center mt-2">
                                            <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Avertissement</span>
                                            <span class="text-xs text-gray-500 ml-2">Capteur IoT • Il y a 2h</span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button onclick="resolveAlert(2)" class="text-xs px-3 py-1 bg-green-100 text-green-800 rounded hover:bg-green-200">
                                            <i class="fas fa-check mr-1"></i>Résoudre
                                        </button>
                                        <button onclick="viewAlertDetails(2)" class="text-xs px-3 py-1 bg-blue-100 text-blue-800 rounded hover:bg-blue-200">
                                            <i class="fas fa-eye mr-1"></i>Détails
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Alerte Information -->
                            <div class="p-4 border-l-4 border-blue-500 bg-blue-50 rounded-lg">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="flex items-center mb-1">
                                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                            <p class="font-medium text-gray-800">Mise à jour système disponible</p>
                                        </div>
                                        <p class="text-sm text-gray-600">Nouvelle version v2.3.1 prête pour installation</p>
                                        <div class="flex items-center mt-2">
                                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Information</span>
                                            <span class="text-xs text-gray-500 ml-2">Système • Aujourd'hui</span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button onclick="viewUpdateDetails()" class="text-xs px-3 py-1 bg-blue-100 text-blue-800 rounded hover:bg-blue-200">
                                            <i class="fas fa-eye mr-1"></i>Détails
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Historique des Alertes -->
                    <div class="bg-white rounded-xl shadow-md">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Historique des Alertes (7 derniers jours)</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Heure</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Critique
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Batterie capteur #12 épuisée</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Capteur IoT</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Hier 14:30</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Résolue
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewAlertHistory(1)" class="text-blue-600 hover:text-blue-900 mr-3">Voir</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Avertissement
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">pH élevé dans champ #3</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Inspection</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Hier 10:15</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                En cours
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewAlertHistory(2)" class="text-blue-600 hover:text-blue-900 mr-3">Voir</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Information
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Nouvel agriculteur enregistré</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Système</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Avant-hier 08:45</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                Archivée
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewAlertHistory(3)" class="text-blue-600 hover:text-blue-900 mr-3">Voir</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <div class="text-sm text-gray-500">
                                    Affichage de 1 à 3 sur 23 alertes
                                </div>
                                <div class="flex space-x-2">
                                    <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                        Précédent
                                    </button>
                                    <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded">1</button>
                                    <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                        Suivant
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paramètres Section -->
            <div id="admin-settings" class="section-content">
                <div class="container mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Paramètres du Système</h2>
                            <p class="text-gray-600">Configurez les préférences de votre plateforme</p>
                        </div>
                        <button onclick="saveSettings()" class="mt-4 md:mt-0 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                            <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                        </button>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Paramètres Généraux -->
                        <div class="lg:col-span-2 bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-6">Paramètres Généraux</h3>
                            
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la Plateforme</label>
                                    <input type="text" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="AgroGPS RDC">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                                    <div class="flex items-center space-x-4">
                                        <div class="w-16 h-16 rounded-lg bg-green-100 flex items-center justify-center">
                                            <i class="fas fa-seedling text-green-600 text-2xl"></i>
                                        </div>
                                        <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                            <i class="fas fa-upload mr-2"></i>Changer
                                        </button>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Fuseau Horaire</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option>Afrique Centrale (UTC+2)</option>
                                        <option>UTC</option>
                                        <option>Europe/Paris (UTC+1)</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Langue</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option>Français</option>
                                        <option>Anglais</option>
                                        <option>Lingala</option>
                                        <option>Swahili</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Format de Date</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option>JJ/MM/AAAA (15/05/2024)</option>
                                        <option>AAAA-MM-JJ (2024-05-15)</option>
                                        <option>MM/JJ/AAAA (05/15/2024)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Paramètres de Notification -->
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-6">Notifications</h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">Alertes par Email</p>
                                        <p class="text-sm text-gray-600">Recevoir les alertes critiques par email</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">Notifications Push</p>
                                        <p class="text-sm text-gray-600">Activer les notifications navigateur</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-800">Rapports Hebdomadaires</p>
                                        <p class="text-sm text-gray-600">Recevoir un résumé hebdomadaire</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                
                                <div class="pt-4 border-t border-gray-200">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email de Notification</label>
                                    <input type="email" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="admin@agrovision.cd">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paramètres Avancés -->
                    <div class="mt-6 bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6">Paramètres Avancés</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Fréquence de Sauvegarde</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option>Quotidienne</option>
                                    <option>Hebdomadaire</option>
                                    <option>Mensuelle</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Limite d'Export de Données</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option>10 000 lignes</option>
                                    <option>50 000 lignes</option>
                                    <option>100 000 lignes</option>
                                    <option>Illimité</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">API Key</label>
                                <div class="flex">
                                    <input type="text" class="flex-1 p-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" value="sk_test_51Hx...W7H2" readonly>
                                    <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-r-lg hover:bg-gray-200 border-l-0">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Clé d'API pour intégrations tierces</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Mode Maintenance</label>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    <span class="ml-3 text-sm font-medium text-gray-700">Activer</span>
                                </label>
                                <p class="text-xs text-gray-500 mt-1">Mettre la plateforme en mode maintenance</p>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="font-medium text-gray-800 mb-4">Zone Dangereuse</h4>
                            <div class="space-y-4">
                                <button onclick="showResetDialog()" class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg hover:bg-yellow-200 flex items-center">
                                    <i class="fas fa-undo mr-2"></i>Réinitialiser les Paramètres
                                </button>
                                <button onclick="showPurgeDialog()" class="px-4 py-2 bg-red-100 text-red-800 rounded-lg hover:bg-red-200 flex items-center">
                                    <i class="fas fa-trash-alt mr-2"></i>Purger les Données Anciennes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interface Inspecteur -->
        <div id="inspector-interface" class="user-interface">
            <!-- Contenu de l'interface Inspecteur -->
        </div>

        <!-- Interface Agriculteur -->
        <div id="farmer-interface" class="user-interface">
            <!-- Contenu de l'interface Agriculteur -->
        </div>
    </div>
<script>
(async function(){
  // 1) Charger données du dashboard
  const dashRes = await fetch('api/dashboard.php');
  const DASH = await dashRes.json();

  // 2) Injecter KPIs (ajoute juste ces IDs dans ton HTML si possible)
  const setText = (id, v) => { const el=document.getElementById(id); if(el) el.textContent = v; };
  setText('kpi-users', DASH.kpi.users_total);
  setText('kpi-farms', DASH.kpi.exploitations_total);
  setText('kpi-alerts', DASH.kpi.alerts_active);
  if(DASH.kpi.rendement_moyen!==null) setText('kpi-yield', DASH.kpi.rendement_moyen+' t/ha');

  // 3) Chart: Croissance des utilisateurs
  const ug = document.getElementById('userGrowthChart');
  if(ug && window.Chart){
    new Chart(ug.getContext('2d'),{
      type:'line',
      data:{ labels: DASH.user_growth.labels, datasets:[{ label:'Nouveaux utilisateurs', data: DASH.user_growth.data, fill:false, tension:0.3 }] },
      options:{ responsive:true, maintainAspectRatio:false, scales:{ x:{ type:'time', time:{ unit:'day' } }, y:{ beginAtZero:true, precision:0 } } }
    });
  }

  // 4) Chart: Répartition des exploitations par culture
  const fd = document.getElementById('farmDistributionChart');
  if(fd && window.Chart){
    new Chart(fd.getContext('2d'),{
      type:'doughnut',
      data:{ labels: DASH.cultures.labels, datasets:[{ data: DASH.cultures.data }] },
      options:{ responsive:true, maintainAspectRatio:false }
    });
  }

  // 5) Carte Leaflet
  const mapEl = document.getElementById('farmMap');
  if(mapEl && window.L){
    const map = L.map('farmMap').setView([-2.88, 23.65], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
    (DASH.map.points||[]).forEach(p=> L.marker([p.lat,p.lng]).addTo(map).bindPopup(p.popup));
  }

  // 6) Liste Utilisateurs (table dynamique)
  async function loadUsers(page=1, per=25){
    const r = await fetch(`api/users_list.php?page=${page}&per=${per}`);
    const j = await r.json();
    const tb = document.getElementById('usersTableBody'); if(!tb) return;
    tb.innerHTML = j.data.map(u=>`<tr>
      <td class="px-6 py-4"><input type="checkbox" class="rounded border-gray-300"></td>
      <td class="px-6 py-4">
        <div class="flex items-center">
          <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3"><i class="fas fa-user text-green-700"></i></div>
          <div><p class="font-medium text-gray-800">${u.nom}</p><p class="text-xs text-gray-500">${u.email}</p></div>
        </div>
      </td>
      <td class="px-6 py-4 capitalize">${u.role}</td>
      <td class="px-6 py-4 text-sm text-gray-600">—</td>
      <td class="px-6 py-4 text-sm text-gray-600">${u.date_creation}</td>
      <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${u.role==='agriculteur'?'bg-green-100 text-green-800': (u.role==='inspecteur'?'bg-yellow-100 text-yellow-800':'bg-blue-100 text-blue-800')}">${u.role}</span></td>
      <td class="px-6 py-4 text-sm"><button class="text-blue-600 hover:underline">Voir</button></td>
    </tr>`).join('');
    const totalEl = document.getElementById('totalUsers'); if(totalEl) totalEl.textContent = j.pagination.total;
    const countEl = document.getElementById('userCount'); if(countEl) countEl.textContent = j.pagination.total + ' utilisateurs trouvés';
  }
  loadUsers();

  // 7) Liste Exploitations (table dynamique)
  async function loadFarms(page=1, per=10){
    const r = await fetch(`api/exploitations_list.php?page=${page}&per=${per}`);
    const j = await r.json();
    const tb = document.getElementById('farmsTableBody'); if(!tb) return;
    tb.innerHTML = j.data.map(f=>`<tr>
      <td class="px-6 py-4"><div class="font-medium text-gray-800">${f.nom_champ}</div></td>
      <td class="px-6 py-4 text-sm text-gray-600">${f.agriculteur}</td>
      <td class="px-6 py-4 text-sm text-gray-600">${f.localisation || '—'}</td>
      <td class="px-6 py-4 text-sm text-gray-600">${f.superficie} ha</td>
      <td class="px-6 py-4 text-sm text-gray-600">${f.culture}</td>
      <td class="px-6 py-4 text-sm text-gray-600">—</td>
      <td class="px-6 py-4 text-sm text-gray-600"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span></td>
      <td class="px-6 py-4 text-sm"><button class="text-blue-600 hover:underline">Détails</button></td>
    </tr>`).join('');
  }
  loadFarms();
})();
</script>

</body>
</html>