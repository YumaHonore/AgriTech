<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroGPS - Gestion des Alertes</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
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
        .alert-critical {
            border-left: 4px solid #ef4444;
        }
        .alert-warning {
            border-left: 4px solid #f59e0b;
        }
        .alert-info {
            border-left: 4px solid #3b82f6;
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
                        <h1 class="text-xl font-bold">Gestion des Alertes</h1>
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
                                        <p class="text-sm font-medium text-gray-800">Nouvelle alerte météo</p>
                                        <p class="text-xs text-gray-500">Il y a 2 heures</p>
                                    </div>
                                    <div class="p-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Inspection programmée</p>
                                        <p class="text-xs text-gray-500">Hier</p>
                                    </div>
                                    <div class="p-3 hover:bg-gray-50 cursor-pointer">
                                        <p class="text-sm font-medium text-gray-800">Rapport de sol disponible</p>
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
                            <i class="fas fa-user-shield mr-2"></i>Profil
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
            <!-- Filtres et actions -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" placeholder="Rechercher des alertes..." class="w-full p-3 pl-10 border border-gray-300 rounded-lg">
                            <i class="fas fa-search absolute left-3 top-4 text-gray-400"></i>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <select class="p-3 border border-gray-300 rounded-lg text-sm">
                            <option value="">Tous les types</option>
                            <option value="meteo">Météo</option>
                            <option value="ravageurs">Ravageurs</option>
                            <option value="sol">Sol</option>
                            <option value="irrigation">Irrigation</option>
                        </select>
                        <select class="p-3 border border-gray-300 rounded-lg text-sm">
                            <option value="">Tous les statuts</option>
                            <option value="non-lu">Non lues</option>
                            <option value="en-cours">En cours</option>
                            <option value="resolu">Résolues</option>
                        </select>
                        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                            <i class="fas fa-filter mr-1"></i>Filtrer
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Statistiques des alertes -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Alertes aujourd'hui</p>
                            <p class="text-xl md:text-2xl font-bold text-red-600">5</p>
                        </div>
                        <i class="fas fa-exclamation-circle text-2xl md:text-3xl text-red-600 opacity-20"></i>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Alertes cette semaine</p>
                            <p class="text-xl md:text-2xl font-bold text-yellow-600">12</p>
                        </div>
                        <i class="fas fa-exclamation-triangle text-2xl md:text-3xl text-yellow-600 opacity-20"></i>
                    </div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Non résolues</p>
                            <p class="text-xl md:text-2xl font-bold text-blue-600">8</p>
                        </div>
                        <i class="fas fa-clock text-2xl md:text-3xl text-blue-600 opacity-20"></i>
                    </div>
                </div>
            </div>
            
            <!-- Liste des alertes -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
                <div class="p-4 md:p-6 border-b border-gray-200">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800">
                        <i class="fas fa-list-ul text-green-600 mr-2"></i>Liste des Alertes
                    </h3>
                </div>
                
                <div class="divide-y divide-gray-200">
                    <!-- Alerte critique -->
                    <div class="p-4 md:p-6 hover:bg-gray-50 alert-critical">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                                            <i class="fas fa-exclamation text-red-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="flex items-center">
                                            <h4 class="font-bold text-red-800">Infestation de chenilles</h4>
                                            <span class="ml-2 text-xs bg-red-100 text-red-800 px-2 py-1 rounded">Critique</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">Champ Maïs1 - Kinshasa, Nsele</p>
                                        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-clock mr-1"></i> Aujourd'hui 08:45</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm">
                                    <i class="fas fa-check mr-1"></i>Résoudre
                                </button>
                                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                    <i class="fas fa-eye mr-1"></i>Voir
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Alerte warning -->
                    <div class="p-4 md:p-6 hover:bg-gray-50 alert-warning">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center">
                                            <i class="fas fa-exclamation text-yellow-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="flex items-center">
                                            <h4 class="font-bold text-yellow-800">Humidité sol faible</h4>
                                            <span class="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Avertissement</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">Champ Haricot2 - Kinshasa, Nsele</p>
                                        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-clock mr-1"></i> Hier 14:30</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700 text-sm">
                                    <i class="fas fa-check mr-1"></i>Résoudre
                                </button>
                                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                    <i class="fas fa-eye mr-1"></i>Voir
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Alerte info -->
                    <div class="p-4 md:p-6 hover:bg-gray-50 alert-info">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-info text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="flex items-center">
                                            <h4 class="font-bold text-blue-800">Alerte météo</h4>
                                            <span class="ml-2 text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Information</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">Pluies fortes prévues dans 48h</p>
                                        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-clock mr-1"></i> 15 Mai 2024</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                    <i class="fas fa-check mr-1"></i>Marquer comme lu
                                </button>
                                <button class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-sm">
                                    <i class="fas fa-eye mr-1"></i>Voir
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Autres alertes -->
                    <div class="p-4 md:p-6 hover:bg-gray-50 alert-warning">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center">
                                            <i class="fas fa-exclamation text-yellow-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="flex items-center">
                                            <h4 class="font-bold text-yellow-800">Carence en nutriments</h4>
                                            <span class="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Avertissement</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">Champ Maïs1 - Kinshasa, Nsele</p>
                                        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-clock mr-1"></i> 14 Mai 2024</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700 text-sm">
                                    <i class="fas fa-check mr-1"></i>Résoudre
                                </button>
                                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                    <i class="fas fa-eye mr-1"></i>Voir
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-4 md:p-6 hover:bg-gray-50 alert-info">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-info text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="flex items-center">
                                            <h4 class="font-bold text-blue-800">Visite d'inspection programmée</h4>
                                            <span class="ml-2 text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Information</span>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">Inspecteur: Marie Tshisekedi - 20 Mai 2024</p>
                                        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-clock mr-1"></i> 12 Mai 2024</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                    <i class="fas fa-check mr-1"></i>Marquer comme lu
                                </button>
                                <button class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-sm">
                                    <i class="fas fa-eye mr-1"></i>Voir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="p-4 border-t border-gray-200 bg-gray-50">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            <span>5 alertes affichées sur 12</span>
                        </div>
                        <div class="flex space-x-2">
                            <button class="bg-white border border-gray-300 text-gray-700 px-3 py-1 rounded hover:bg-gray-50 text-sm">
                                Précédent
                            </button>
                            <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-sm">
                                Suivant
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Création d'alerte manuelle -->
            <div class="bg-white rounded-xl shadow-md p-4 md:p-6">
                <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-plus-circle text-green-600 mr-2"></i>Créer une Alerte Manuelle
                </h3>
                <form>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type d'alerte</label>
                            <select class="w-full p-3 border border-gray-300 rounded-lg" required>
                                <option value="">Sélectionner...</option>
                                <option value="meteo">Météo</option>
                                <option value="ravageurs">Ravageurs</option>
                                <option value="maladies">Maladies</option>
                                <option value="sol">Sol</option>
                                <option value="irrigation">Irrigation</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Niveau de gravité</label>
                            <select class="w-full p-3 border border-gray-300 rounded-lg" required>
                                <option value="">Sélectionner...</option>
                                <option value="critique">Critique</option>
                                <option value="avertissement">Avertissement</option>
                                <option value="information">Information</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                            <input type="text" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Titre de l'alerte" required>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea rows="3" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Décrivez l'alerte en détail..." required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Champ concerné</label>
                            <select class="w-full p-3 border border-gray-300 rounded-lg">
                                <option value="">Sélectionner un champ...</option>
                                <option value="1">Champ Maïs1</option>
                                <option value="2">Champ Haricot2</option>
                                <option value="3">Tous les champs</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date d'expiration</label>
                            <input type="date" class="w-full p-3 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="reset" class="bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </button>
                        <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
                            <i class="fas fa-save mr-2"></i>Enregistrer l'alerte
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h4 class="text-lg font-bold mb-4">AgroGPS</h4>
                        <p class="text-gray-300">Plateforme intelligente de gestion agricole avec analyses prédictives et outils de décision avancés.</p>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-4">Contact</h4>
                        <div class="space-y-2">
                            <p class="text-gray-300"><i class="fas fa-phone mr-2"></i> +243 81 234 5678</p>
                            <p class="text-gray-300"><i class="fas fa-envelope mr-2"></i> contact@agrogps.cd</p>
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
                    <p>&copy; 2025 GPS. Tous droits réservés.</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Variables globales
        let isSidebarCollapsed = false;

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

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Fermer le sidebar sur les petits écrans
            if (window.innerWidth < 1024) {
                toggleSidebar();
            }
        });
    </script>
</body>
</html>