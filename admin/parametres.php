<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Agro GPS</title>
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
        .settings-tab {
            display: none;
        }
        .settings-tab.active {
            display: block;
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
                        <h1 class="text-xl font-bold">Paramètres</h1>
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
                            <i class="fas fa-user-shield mr-2"></i>Profil
                        </a>
                        <a href="settings.html" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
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

        <!-- Contenu des paramètres -->
        <div class="container mx-auto px-4 py-8">
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <!-- Onglets -->
                <div class="border-b border-gray-200">
                    <nav class="flex -mb-px">
                        <button onclick="showSettingsTab('general')" class="py-4 px-6 text-center border-b-2 font-medium text-sm border-green-500 text-green-600">
                            <i class="fas fa-cog mr-2"></i>Général
                        </button>
                        <button onclick="showSettingsTab('account')" class="py-4 px-6 text-center border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            <i class="fas fa-user mr-2"></i>Compte
                        </button>
                        <button onclick="showSettingsTab('notifications')" class="py-4 px-6 text-center border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            <i class="fas fa-bell mr-2"></i>Notifications
                        </button>
                        <button onclick="showSettingsTab('security')" class="py-4 px-6 text-center border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            <i class="fas fa-shield-alt mr-2"></i>Sécurité
                        </button>
                        <button onclick="showSettingsTab('integrations')" class="py-4 px-6 text-center border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            <i class="fas fa-plug mr-2"></i>Intégrations
                        </button>
                    </nav>
                </div>
                
                <!-- Contenu des onglets -->
                <div class="p-6">
                    <!-- Onglet Général -->
                    <div id="general-tab" class="settings-tab active">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Paramètres Généraux</h2>
                        
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Langue</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg">
                                        <option value="fr">Français</option>
                                        <option value="en">English</option>
                                        <option value="ln">Lingala</option>
                                        <option value="sw">Swahili</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Fuseau horaire</label>
                                    <select class="w-full p-2 border border-gray-300 rounded-lg">
                                        <option value="Africa/Kinshasa">Kinshasa (UTC+1)</option>
                                        <option value="Africa/Lubumbashi">Lubumbashi (UTC+2)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Thème</label>
                                <div class="flex space-x-4">
                                    <div class="flex items-center">
                                        <input id="theme-light" name="theme" type="radio" checked class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <label for="theme-light" class="ml-2 block text-sm text-gray-700">
                                            <i class="fas fa-sun mr-1"></i> Clair
                                        </label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="theme-dark" name="theme" type="radio" class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <label for="theme-dark" class="ml-2 block text-sm text-gray-700">
                                            <i class="fas fa-moon mr-1"></i> Sombre
                                        </label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="theme-system" name="theme" type="radio" class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <label for="theme-system" class="ml-2 block text-sm text-gray-700">
                                            <i class="fas fa-desktop mr-1"></i> Système
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Densité d'affichage</label>
                                <div class="flex space-x-4">
                                    <div class="flex items-center">
                                        <input id="density-comfortable" name="density" type="radio" checked class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <label for="density-comfortable" class="ml-2 block text-sm text-gray-700">
                                            Confortable
                                        </label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="density-compact" name="density" type="radio" class="h-4 w-4 text-green-600 focus:ring-green-500">
                                        <label for="density-compact" class="ml-2 block text-sm text-gray-700">
                                            Compact
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="pt-4 border-t border-gray-200 flex justify-end">
                                <button type="button" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 mr-3">
                                    Annuler
                                </button>
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                    Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Onglet Compte -->
                    <div id="account-tab" class="settings-tab">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Paramètres du Compte</h2>
                        
                        <form class="space-y-6">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <img class="h-16 w-16 rounded-full" src="https://ui-avatars.com/api/?name=Admin&background=random" alt="Photo de profil">
                                </div>
                                <div>
                                    <button type="button" class="bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        <i class="fas fa-camera mr-1"></i> Changer
                                    </button>
                                    <button type="button" class="ml-3 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        <i class="fas fa-trash mr-1"></i> Supprimer
                                    </button>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                                    <input type="text" value="Admin" class="w-full p-2 border border-gray-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" value="admin@agrogps.cd" class="w-full p-2 border border-gray-300 rounded-lg">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                                <input type="text" value="Administrateur" disabled class="w-full p-2 border border-gray-300 rounded-lg bg-gray-100">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Zone</label>
                                <select class="w-full p-2 border border-gray-300 rounded-lg">
                                    <option value="kinshasa">Kinshasa</option>
                                    <option value="kongo-central">Kongo Central</option>
                                    <option value="kwilu">Kwilu</option>
                                    <option value="nord-kivu">Nord-Kivu</option>
                                    <option value="all" selected>Tout le pays</option>
                                </select>
                            </div>
                            
                            <div class="pt-4 border-t border-gray-200 flex justify-end">
                                <button type="button" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 mr-3">
                                    Annuler
                                </button>
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                    Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Onglet Notifications -->
                    <div id="notifications-tab" class="settings-tab">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Préférences de Notifications</h2>
                        
                        <form class="space-y-6">
                            <div>
                                <h3 class="text-lg font-medium text-gray-800 mb-3">Alertes Système</h3>
                                <div class="space-y-3">
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="notif-system" name="notif-system" type="checkbox" checked class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="notif-system" class="font-medium text-gray-700">Alertes système importantes</label>
                                            <p class="text-gray-500">Recevoir les notifications critiques sur le système</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="notif-updates" name="notif-updates" type="checkbox" checked class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="notif-updates" class="font-medium text-gray-700">Mises à jour</label>
                                            <p class="text-gray-500">Recevoir les notifications de nouvelles versions</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-medium text-gray-800 mb-3">Alertes Agricoles</h3>
                                <div class="space-y-3">
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="notif-weather" name="notif-weather" type="checkbox" checked class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="notif-weather" class="font-medium text-gray-700">Alertes météo</label>
                                            <p class="text-gray-500">Recevoir les alertes météorologiques importantes</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="notif-pests" name="notif-pests" type="checkbox" checked class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="notif-pests" class="font-medium text-gray-700">Alertes ravageurs</label>
                                            <p class="text-gray-500">Recevoir les alertes sur les risques de ravageurs</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="notif-market" name="notif-market" type="checkbox" class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="notif-market" class="font-medium text-gray-700">Alertes marché</label>
                                            <p class="text-gray-500">Recevoir les alertes sur les prix du marché</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-medium text-gray-800 mb-3">Méthodes de Notification</h3>
                                <div class="space-y-3">
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="notif-email" name="notif-email" type="checkbox" checked class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="notif-email" class="font-medium text-gray-700">Email</label>
                                            <p class="text-gray-500">admin@agrogps.cd</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="notif-sms" name="notif-sms" type="checkbox" class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="notif-sms" class="font-medium text-gray-700">SMS</label>
                                            <p class="text-gray-500">+243 81 234 5678</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="notif-inapp" name="notif-inapp" type="checkbox" checked class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="notif-inapp" class="font-medium text-gray-700">Dans l'application</label>
                                            <p class="text-gray-500">Notifications dans l'interface</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="pt-4 border-t border-gray-200 flex justify-end">
                                <button type="button" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 mr-3">
                                    Annuler
                                </button>
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                    Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Onglet Sécurité -->
                    <div id="security-tab" class="settings-tab">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Sécurité et Connexion</h2>
                        
                        <form class="space-y-6">
                            <div>
                                <h3 class="text-lg font-medium text-gray-800 mb-3">Changer le mot de passe</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe actuel</label>
                                        <input type="password" class="w-full p-2 border border-gray-300 rounded-lg">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
                                        <input type="password" class="w-full p-2 border border-gray-300 rounded-lg">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le nouveau mot de passe</label>
                                        <input type="password" class="w-full p-2 border border-gray-300 rounded-lg">
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-medium text-gray-800 mb-3">Authentification à deux facteurs</h3>
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input id="2fa-enabled" name="2fa-enabled" type="checkbox" class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="2fa-enabled" class="font-medium text-gray-700">Activer l'authentification à deux facteurs</label>
                                        <p class="text-gray-500">Ajoutez une couche de sécurité supplémentaire à votre compte</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-medium text-gray-800 mb-3">Sessions actives</h3>
                                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 rounded-lg">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Appareil</th>
                                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Localisation</th>
                                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500">Dernière activité</th>
                                                <th scope="col" class="relative py-3 pl-3 pr-4"><span class="sr-only">Action</span></th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-desktop mr-2 text-gray-500"></i>
                                                        <div>
                                                            <p>Chrome sur Windows</p>
                                                            <p class="text-xs text-gray-500">192.168.1.1</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Kinshasa, RD Congo</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Aujourd'hui à 10:30</td>
                                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium">
                                                    <button class="text-red-600 hover:text-red-900">Déconnecter</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-mobile-alt mr-2 text-gray-500"></i>
                                                        <div>
                                                            <p>Safari sur iPhone</p>
                                                            <p class="text-xs text-gray-500">192.168.1.2</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Lubumbashi, RD Congo</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">Hier à 14:45</td>
                                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium">
                                                    <button class="text-red-600 hover:text-red-900">Déconnecter</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="pt-4 border-t border-gray-200 flex justify-end">
                                <button type="button" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 mr-3">
                                    Annuler
                                </button>
                                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                    Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Onglet Intégrations -->
                    <div id="integrations-tab" class="settings-tab">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Intégrations</h2>
                        
                        <div class="space-y-6">
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-cloud text-blue-600"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium text-gray-800">Météo Agricole</h3>
                                            <p class="text-sm text-gray-500">Données météo en temps réel</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Connecté</span>
                                        <button class="ml-3 text-red-600 hover:text-red-900 text-sm">
                                            Déconnecter
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                                            <i class="fas fa-chart-line text-purple-600"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium text-gray-800">Marché Agricole</h3>
                                            <p class="text-sm text-gray-500">Prix des produits agricoles</p>
                                        </div>
                                    </div>
                                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                                        Connecter
                                    </button>
                                </div>
                            </div>
                            
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                            <i class="fas fa-satellite-dish text-yellow-600"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium text-gray-800">Images Satellite</h3>
                                            <p class="text-sm text-gray-500">Suivi des cultures par satellite</p>
                                        </div>
                                    </div>
                                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                                        Connecter
                                    </button>
                                </div>
                            </div>
                            
                            <div class="pt-4 border-t border-gray-200 flex justify-end">
                                <button type="button" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">
                                    Annuler
                                </button>
                                <button type="button" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                    Enregistrer
                                </button>
                            </div>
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
                        <h4 class="text-lg font-bold mb-4">Agro GPS</h4>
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
                    <p>&copy; 2024 Agro GPS. Tous droits réservés.</p>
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

        // Gestion des onglets de paramètres
        function showSettingsTab(tabId) {
            // Retirer la classe active de tous les boutons d'onglet
            document.querySelectorAll('[onclick^="showSettingsTab"]').forEach(button => {
                button.classList.remove('border-green-500', 'text-green-600');
                button.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Ajouter la classe active au bouton sélectionné
            const activeButton = document.querySelector(`[onclick="showSettingsTab('${tabId}')"]`);
            activeButton.classList.add('border-green-500', 'text-green-600');
            activeButton.classList.remove('border-transparent', 'text-gray-500');
            
            // Masquer tous les onglets de contenu
            document.querySelectorAll('.settings-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Afficher l'onglet sélectionné
            document.getElementById(`${tabId}-tab`).classList.add('active');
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