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
                <a href="index.php" class="sidebar-item flex items-center p-3 rounded-lg active">
                    <i class="fas fa-tachometer-alt text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Tableau de bord</span>
                    <span class="ml-auto sidebar-text">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">5</span>
                    </span>
                </a>
                <a href="utilisateurs.php" class="sidebar-item flex items-center p-3 rounded-lg">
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

        <!-- Inspector Menu -->
        <!-- <div class="flex-1 overflow-y-auto py-2 user-interface">
            <div class="space-y-1 px-2">
                <a href="inspections.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-clipboard-check text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Mes Inspections</span>
                </a>
                <a href="calendrier.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-calendar-alt text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Calendrier</span>
                </a>
                <a href="agriculteurs.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-users text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Agriculteurs</span>
                </a>
                <a href="mesrapports.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-file-medical text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Mes Rapports</span>
                </a>
                <a href="terrain.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-mobile-alt text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Mode Terrain</span>
                </a>
            </div>
        </div> -->

        <!-- Farmer Menu -->
        <!-- <div class="flex-1 overflow-y-auto py-2 user-interface">
            <div class="space-y-1 px-2">
                <a href="accueil.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-home text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Accueil</span>
                </a>
                <a href="meschamps.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-tractor text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Mes Champs</span>
                </a>
                <a href="activites.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-calendar text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Activités</span>
                </a>
                <a href="marche.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-chart-line text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Marché</span>
                </a>
                <a href="conseils.php" class="sidebar-item flex items-center p-3 rounded-lg">
                    <i class="fas fa-lightbulb text-gray-600 w-6 text-center"></i>
                    <span class="ml-3 sidebar-text">Conseils</span>
                </a>
            </div>
        </div> -->

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-gray-200">
            <a href="reduire.php" class="w-full flex items-center justify-center p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-chevron-left"></i>
                <span class="ml-3 sidebar-text">Réduire</span>
            </a>
        </div>
    </div>
</div>

<!-- Mobile Navigation -->
<!-- <div class="mobile-nav bg-white border-t border-gray-200">
    <div class="flex justify-around py-2">
        <a href="accueil.php" class="mobile-nav-item active flex flex-col items-center py-1 px-2 rounded-lg">
            <i class="fas fa-home text-lg mb-1"></i>
            <span class="text-xs">Accueil</span>
        </a>
        <a href="donnees.php" class="mobile-nav-item flex flex-col items-center py-1 px-2 rounded-lg">
            <i class="fas fa-chart-bar text-lg mb-1"></i>
            <span class="text-xs">Données</span>
        </a>
        <a href="carte.php" class="mobile-nav-item flex flex-col items-center py-1 px-2 rounded-lg">
            <i class="fas fa-map text-lg mb-1"></i>
            <span class="text-xs">Carte</span>
        </a>
        <a href="alertes.php" class="mobile-nav-item flex flex-col items-center py-1 px-2 rounded-lg relative">
            <i class="fas fa-bell text-lg mb-1"></i>
            <span class="text-xs">Alertes</span>
            <div class="notification-dot"></div>
        </a>
        <a href="plus.php" class="mobile-nav-item flex flex-col items-center py-1 px-2 rounded-lg">
            <i class="fas fa-ellipsis-h text-lg mb-1"></i>
            <span class="text-xs">Plus</span>
        </a>
    </div>
</div>
 -->

