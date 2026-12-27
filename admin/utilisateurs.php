<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - AgroGPS</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1a5e3a 0%, #0d2818 100%);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Sidebar styles */
        .sidebar {
            width: 260px;
            transition: all 0.3s;
        }
        .sidebar.collapsed {
            width: 80px;
        }
        .sidebar.collapsed .sidebar-text {
            display: none;
        }
        .sidebar-item {
            transition: all 0.3s;
        }
        .sidebar-item:hover {
            background-color: #f3f4f6;
        }
        .sidebar-item.active {
            background-color: #e5e7eb;
        }
        .status-online {
            background-color: #10b981;
        }
        .notification-dot {
            position: absolute;
            top: 0;
            right: 0;
            width: 8px;
            height: 8px;
            background-color: #ef4444;
            border-radius: 50%;
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        .mobile-nav {
            display: none;
        }
        @media (max-width: 768px) {
            .desktop-sidebar {
                display: none;
            }
            .mobile-nav {
                display: block;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 50;
            }
            .mobile-nav-item {
                color: #6b7280;
            }
            .mobile-nav-item.active {
                color: #1f2937;
                background-color: #f3f4f6;
            }
        }
        
        /* Main content adjustment */
        .main-content {
            margin-left: 260px;
            transition: margin-left 0.3s;
        }
        .sidebar.collapsed ~ .main-content {
            margin-left: 80px;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding-bottom: 60px; /* Space for mobile nav */
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Desktop Sidebar -->
    <div id="sidebar" class="sidebar fixed h-full bg-white shadow-lg z-40 desktop-sidebar">
        <div class="flex flex-col h-full">
            <!-- Logo -->
            <div class="p-4 flex items-center justify-center border-b border-gray-200">
                <i class="fas fa-seedling text-3xl text-green-600"></i>
                <span id="logo-text" class="ml-3 text-xl font-bold text-gray-800 sidebar-text">AgroGPS</span>
            </div>

            <!-- User Profile -->
            <div class="p-4 border-b border-gray-200 flex items-center">
                <div class="relative">
                    <div class="w-10 h-10 rounded-full bg-green-200 flex items-center justify-center">
                        <i class="fas fa-user text-green-800"></i>
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white status-online"></div>
                </div>
                <div class="ml-3 sidebar-text">
                    <p class="font-medium text-gray-800" id="username">Administrateur</p>
                    <p class="text-xs text-gray-500" id="user-role">Super Admin</p>
                </div>
            </div>

            <!-- Admin Menu -->
            <div class="flex-1 overflow-y-auto py-2 user-interface active">
                <div class="space-y-1 px-2">
                    <a href="index.php" class="sidebar-item flex items-center p-3 rounded-lg">
                        <i class="fas fa-tachometer-alt text-gray-600 w-6 text-center"></i>
                        <span class="ml-3 sidebar-text">Tableau de bord</span>
                        <span class="ml-auto sidebar-text">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">5</span>
                        </span>
                    </a>
                    <a href="utilisateurs.php" class="sidebar-item flex items-center p-3 rounded-lg active">
                        <i class="fas fa-users-cog text-gray-600 w-6 text-center"></i>
                        <span class="ml-3 sidebar-text">Utilisateurs</span>
                        <span class="ml-auto sidebar-text">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">152</span>
                        </span>
                    </a>
                    <a href="exploitations.php" class="sidebar-item flex items-center p-3 rounded-lg">
                        <i class="fas fa-map-marked-alt text-gray-600 w-6 text-center"></i>
                        <span class="ml-3 sidebar-text">Exploitations</span>
                        <span class="ml-auto sidebar-text">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-purple-100 text-purple-800">87</span>
                        </span>
                    </a>
                    <a href="analytics.php" class="sidebar-item flex items-center p-3 rounded-lg">
                        <i class="fas fa-chart-line text-gray-600 w-6 text-center"></i>
                        <span class="ml-3 sidebar-text">Analytics</span>
                    </a>
                    <a href="rapports.php" class="sidebar-item flex items-center p-3 rounded-lg">
                        <i class="fas fa-file-alt text-gray-600 w-6 text-center"></i>
                        <span class="ml-3 sidebar-text">Rapports</span>
                    </a>
                    <a href="monitoring.php" class="sidebar-item flex items-center p-3 rounded-lg">
                        <i class="fas fa-satellite-dish text-gray-600 w-6 text-center"></i>
                        <span class="ml-3 sidebar-text">Monitoring IoT</span>
                        <span class="ml-auto sidebar-text">
                            <div class="w-2 h-2 bg-green-400 rounded-full pulse-animation"></div>
                        </span>
                    </a>
                    <a href="alertes.php" class="sidebar-item flex items-center p-3 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-gray-600 w-6 text-center"></i>
                        <span class="ml-3 sidebar-text">Alertes</span>
                        <span class="ml-auto sidebar-text">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-red-100 text-red-800">3</span>
                        </span>
                    </a>
                    <a href="parametres.php" class="sidebar-item flex items-center p-3 rounded-lg">
                        <i class="fas fa-cog text-gray-600 w-6 text-center"></i>
                        <span class="ml-3 sidebar-text">Paramètres</span>
                    </a>
                </div>
            </div>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-gray-200">
                <button onclick="toggleSidebar()" class="w-full flex items-center justify-center p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-chevron-left"></i>
                    <span class="ml-3 sidebar-text">Réduire</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header class="gradient-bg text-white shadow-lg">
            <div class="px-4 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <button onclick="toggleSidebar()" class="mr-4 text-white focus:outline-none lg:hidden">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-xl font-bold">Gestion des Utilisateurs</h1>
                            <p class="text-sm text-green-100">Administration des comptes utilisateurs</p>
                        </div>
                    </div>
                    <div class="flex space-x-4 items-center">
                        <div class="hidden md:block relative">
                            <input type="text" placeholder="Rechercher..." class="bg-white bg-opacity-20 text-white placeholder-green-100 px-4 py-2 rounded-lg border border-white border-opacity-30 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50">
                            <i class="fas fa-search absolute right-3 top-3 text-green-100"></i>
                        </div>
                        <div class="relative">
                            <button onclick="showNotificationPanel()" class="p-2 rounded-full hover:bg-white hover:bg-opacity-20 relative">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="notification-dot"></span>
                            </button>
                        </div>
                        <div class="relative">
                            <button onclick="showUserMenu()" class="flex items-center space-x-2 bg-white bg-opacity-20 px-3 py-1 rounded-full hover:bg-opacity-30">
                                <div class="w-8 h-8 rounded-full bg-green-200 flex items-center justify-center">
                                    <i class="fas fa-user text-green-800"></i>
                                </div>
                                <span class="hidden md:inline">Admin</span>
                                <i class="fas fa-chevron-down text-xs ml-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Contenu Principal -->
        <div class="container mx-auto px-4 py-8">
            <!-- En-tête de la page -->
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

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-md card-hover">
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

                <div class="bg-white p-6 rounded-xl shadow-md card-hover">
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

                <div class="bg-white p-6 rounded-xl shadow-md card-hover">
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

                <div class="bg-white p-6 rounded-xl shadow-md card-hover">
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

            <!-- Filtres et Recherche -->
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

            <!-- Tableau des Utilisateurs -->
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
                            <!-- Exemple de ligne - À remplacer dynamiquement -->
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" class="rounded border-gray-300">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                            <span class="text-blue-800 font-medium">A</span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Admin Principal</p>
                                            <p class="text-sm text-gray-600">admin@agrovision.cd</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Administrateur
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    Kinshasa
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    Aujourd'hui 08:45
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Actif
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="editUser(1)" class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="confirmDeleteUser(1)" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- Fin exemple -->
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
                                <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded">1</button>
                                <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">2</button>
                                <button class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300">3</button>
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

    <!-- Mobile Navigation -->
    <div class="mobile-nav bg-white border-t border-gray-200">
        <div class="flex justify-around py-2">
            <a href="dashboard.php" class="mobile-nav-item flex flex-col items-center py-1 px-2 rounded-lg">
                <i class="fas fa-tachometer-alt text-lg mb-1"></i>
                <span class="text-xs">Dashboard</span>
            </a>
            <a href="utilisateurs.php" class="mobile-nav-item active flex flex-col items-center py-1 px-2 rounded-lg">
                <i class="fas fa-users-cog text-lg mb-1"></i>
                <span class="text-xs">Utilisateurs</span>
            </a>
            <a href="exploitations.php" class="mobile-nav-item flex flex-col items-center py-1 px-2 rounded-lg">
                <i class="fas fa-map-marked-alt text-lg mb-1"></i>
                <span class="text-xs">Exploitations</span>
            </a>
            <a href="alertes.php" class="mobile-nav-item flex flex-col items-center py-1 px-2 rounded-lg relative">
                <i class="fas fa-exclamation-triangle text-lg mb-1"></i>
                <span class="text-xs">Alertes</span>
                <div class="notification-dot"></div>
            </a>
            <a href="parametres.php" class="mobile-nav-item flex flex-col items-center py-1 px-2 rounded-lg">
                <i class="fas fa-cog text-lg mb-1"></i>
                <span class="text-xs">Paramètres</span>
            </a>
        </div>
    </div>

    <!-- Modals et Scripts -->
    <script>
        // Variables globales
        let currentPage = 1;
        const usersPerPage = 25;
        let currentSort = { column: 'name', direction: 'asc' };
        
        // Fonction pour basculer la sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
        }

        // Fonction pour afficher la modal d'ajout d'utilisateur
        function showAddUserModal() {
            Swal.fire({
                title: 'Ajouter un nouvel utilisateur',
                html: `
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                            <input type="text" id="swal-name" class="swal2-input" placeholder="Nom complet">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="swal-email" class="swal2-input" placeholder="Email">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                            <select id="swal-role" class="swal2-input">
                                <option value="admin">Administrateur</option>
                                <option value="inspector">Inspecteur</option>
                                <option value="farmer">Agriculteur</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Localisation</label>
                            <input type="text" id="swal-location" class="swal2-input" placeholder="Localisation">
                        </div>
                    </div>
                `,
                focusConfirm: false,
                preConfirm: () => {
                    return {
                        name: document.getElementById('swal-name').value,
                        email: document.getElementById('swal-email').value,
                        role: document.getElementById('swal-role').value,
                        location: document.getElementById('swal-location').value
                    };
                },
                showCancelButton: true,
                confirmButtonText: 'Ajouter',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Ici vous ajouteriez l'utilisateur via AJAX
                    Swal.fire(
                        'Succès!',
                        'L\'utilisateur a été ajouté avec succès.',
                        'success'
                    ).then(() => {
                        // Recharger la liste des utilisateurs
                        // loadUsers();
                    });
                }
            });
        }

        // Fonction pour éditer un utilisateur
        function editUser(userId) {
            // Ici vous récupéreriez les données de l'utilisateur via AJAX
            // Pour l'exemple, nous utilisons des données statiques
            const user = {
                name: "Admin Principal",
                email: "admin@agrovision.cd",
                role: "admin",
                status: "active",
                location: "Kinshasa"
            };

            Swal.fire({
                title: 'Modifier l\'utilisateur',
                html: `
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                            <input type="text" id="swal-name" class="swal2-input" value="${user.name}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="swal-email" class="swal2-input" value="${user.email}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                            <select id="swal-role" class="swal2-input">
                                <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Administrateur</option>
                                <option value="inspector" ${user.role === 'inspector' ? 'selected' : ''}>Inspecteur</option>
                                <option value="farmer" ${user.role === 'farmer' ? 'selected' : ''}>Agriculteur</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                            <select id="swal-status" class="swal2-input">
                                <option value="active" ${user.status === 'active' ? 'selected' : ''}>Actif</option>
                                <option value="pending" ${user.status === 'pending' ? 'selected' : ''}>En attente</option>
                                <option value="inactive" ${user.status === 'inactive' ? 'selected' : ''}>Inactif</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Localisation</label>
                            <input type="text" id="swal-location" class="swal2-input" value="${user.location}">
                        </div>
                    </div>
                `,
                focusConfirm: false,
                preConfirm: () => {
                    return {
                        name: document.getElementById('swal-name').value,
                        email: document.getElementById('swal-email').value,
                        role: document.getElementById('swal-role').value,
                        status: document.getElementById('swal-status').value,
                        location: document.getElementById('swal-location').value
                    };
                },
                showCancelButton: true,
                confirmButtonText: 'Enregistrer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Ici vous mettriez à jour l'utilisateur via AJAX
                    Swal.fire(
                        'Succès!',
                        'L\'utilisateur a été modifié avec succès.',
                        'success'
                    ).then(() => {
                        // Recharger la liste des utilisateurs
                        // loadUsers();
                    });
                }
            });
        }

        // Fonction pour confirmer la suppression d'un utilisateur
        function confirmDeleteUser(userId) {
            Swal.fire({
                title: 'Êtes-vous sûr?',
                text: "Vous ne pourrez pas annuler cette action!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, supprimer!',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Ici vous supprimeriez l'utilisateur via AJAX
                    Swal.fire(
                        'Supprimé!',
                        'L\'utilisateur a été supprimé.',
                        'success'
                    ).then(() => {
                        // Recharger la liste des utilisateurs
                        // loadUsers();
                    });
                }
            });
        }

        // Fonction pour exporter les utilisateurs
        function exportUsers() {
            Swal.fire({
                title: 'Exporter les utilisateurs',
                html: `
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Format</label>
                            <select id="swal-export-format" class="swal2-input">
                                <option value="excel">Excel (.xlsx)</option>
                                <option value="csv">CSV</option>
                                <option value="pdf">PDF</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Inclure</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600" checked>
                                    <span class="ml-2 text-sm text-gray-700">Informations de base</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600">
                                    <span class="ml-2 text-sm text-gray-700">Activités récentes</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600" checked>
                                    <span class="ml-2 text-sm text-gray-700">Statut</span>
                                </label>
                            </div>
                        </div>
                    </div>
                `,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Exporter',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Simulation d'export
                    setTimeout(() => {
                        Swal.fire(
                            'Export réussi!',
                            'Le fichier a été généré et téléchargé.',
                            'success'
                        );
                    }, 1500);
                }
            });
        }

        // Fonction pour appliquer les filtres
        function applyUserFilters() {
            // Ici vous implémenteriez la logique de filtrage
            Swal.fire({
                title: 'Filtres appliqués!',
                text: 'Les filtres ont été appliqués avec succès.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        }

        // Fonction pour effacer les filtres
        function clearUserFilters() {
            document.getElementById('userSearch').value = '';
            document.getElementById('roleFilter').value = '';
            document.getElementById('statusFilter').value = '';
            document.getElementById('provinceFilter').value = '';
            
            // Ici vous réinitialiseriez la liste complète des utilisateurs
            Swal.fire({
                title: 'Filtres effacés!',
                text: 'Tous les filtres ont été réinitialisés.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        }

        // Fonction pour trier les utilisateurs
        function sortUsers(column) {
            // Ici vous implémenteriez la logique de tri
            currentSort.column = column;
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
            
            Swal.fire({
                title: 'Tri appliqué!',
                text: `Tri par ${column} (${currentSort.direction})`,
                icon: 'success',
                confirmButtonText: 'OK'
            });
        }

        // Fonctions de pagination
        function previousPage() {
            if (currentPage > 1) {
                currentPage--;
                // Ici vous chargeriez la page précédente
                updatePaginationUI();
            }
        }

        function nextPage() {
            currentPage++;
            // Ici vous chargeriez la page suivante
            updatePaginationUI();
        }

        function goToPage(page) {
            currentPage = page;
            // Ici vous chargeriez la page spécifique
            updatePaginationUI();
        }

        function updatePaginationUI() {
            // Mettre à jour l'interface utilisateur de pagination
            document.getElementById('showingFrom').textContent = ((currentPage - 1) * usersPerPage) + 1;
            document.getElementById('showingTo').textContent = currentPage * usersPerPage;
            document.getElementById('prevBtn').disabled = currentPage === 1;
            // Ici vous mettriez à jour les numéros de page
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            updatePaginationUI();
            
            // Activer le menu admin et désactiver les autres
            document.querySelectorAll('.user-interface').forEach(ui => {
                ui.classList.remove('active');
            });
            document.querySelector('.user-interface.admin').classList.add('active');
        });
    </script>
</body>
</html>