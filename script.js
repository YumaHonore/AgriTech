<script>
    // Variables globales
    let currentPage = 1;
    const usersPerPage = 25;
    let usersData = [];
    let farmsData = [];
    let sensorsData = [];
    let currentSort = { column: 'name', direction: 'asc' };
    let map;
    let realTimeChart;
    let notificationPanelVisible = false;
    let userMenuVisible = false;
    let sidebarCollapsed = false;

    // Données simulées pour les utilisateurs
    const mockUsers = [
        { id: 1, name: "Admin Principal", email: "admin@agrovision.cd", role: "admin", location: "Kinshasa", lastActive: "Aujourd'hui 08:45", status: "active", avatar: "A" },
        { id: 2, name: "Marie Tshisekedi", email: "marie@agrovision.cd", role: "inspector", location: "Kananga", lastActive: "Aujourd'hui 10:30", status: "active", avatar: "M" },
        { id: 3, name: "Jean Kabila", email: "jean@agrovision.cd", role: "farmer", location: "Nsele", lastActive: "Hier 16:20", status: "pending", avatar: "J" },
        { id: 4, name: "Paul Lumumba", email: "paul@agrovision.cd", role: "farmer", location: "Lubumbashi", lastActive: "Hier 14:15", status: "active", avatar: "P" },
        { id: 5, name: "Sophie Mobutu", email: "sophie@agrovision.cd", role: "inspector", location: "Goma", lastActive: "Aujourd'hui 09:10", status: "active", avatar: "S" },
        { id: 6, name: "David Kasaï", email: "david@agrovision.cd", role: "farmer", location: "Mbuji-Mayi", lastActive: "Il y a 2 jours", status: "inactive", avatar: "D" }
    ];

    // Données simulées pour les exploitations
    const mockFarms = [
        { id: 1, name: "Ferme Lumière", owner: "Jean Kabila", location: "Nsele, Kinshasa", area: "5.2 ha", crops: "Maïs, Haricot", yield: "3.4 t/ha", status: "active" },
        { id: 2, name: "Champs Vert", owner: "Paul Lumumba", location: "Lubumbashi", area: "12.5 ha", crops: "Manioc", yield: "2.8 t/ha", status: "active" },
        { id: 3, name: "Jardin d'Eden", owner: "Sophie Mobutu", location: "Goma", area: "3.7 ha", crops: "Arachide, Soja", yield: "3.1 t/ha", status: "pending" },
        { id: 4, name: "Ferme Espoir", owner: "David Kasaï", location: "Mbuji-Mayi", area: "8.0 ha", crops: "Maïs", yield: "3.5 t/ha", status: "active" },
        { id: 5, name: "Champs Fertiles", owner: "Marie Tshisekedi", location: "Kananga", area: "6.3 ha", crops: "Haricot, Arachide", yield: "2.9 t/ha", status: "inactive" }
    ];

    // Données simulées pour les capteurs IoT
    const mockSensors = [
        { id: 1, name: "Capteur Sol #001", type: "Humidité", location: "Kinshasa, Zone A", lastReading: "62%", battery: "85%", status: "online" },
        { id: 2, name: "Station Météo #12", type: "Météo", location: "Kongo Central", lastReading: "28°C", battery: "72%", status: "online" },
        { id: 3, name: "Capteur Sol #045", type: "Température", location: "Nord-Kivu, Zone C", lastReading: "24°C", battery: "35%", status: "low_battery" },
        { id: 4, name: "Capteur pH #023", type: "pH", location: "Kwilu, Zone B", lastReading: "6.8", battery: "0%", status: "offline" },
        { id: 5, name: "Pluviomètre #08", type: "Pluie", location: "Sud-Kivu", lastReading: "12mm", battery: "68%", status: "online" }
    ];

    // Initialisation de la page
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les données
        usersData = [...mockUsers];
        farmsData = [...mockFarms];
        sensorsData = [...mockSensors];
        
        // Afficher le tableau de bord par défaut
        showSection('admin', 'dashboard', document.querySelector('#admin-menu a.active'));
        
        // Initialiser les graphiques
        initCharts();
        
        // Initialiser la carte
        initMap();
        
        // Remplir les tableaux avec des données
        populateUsersTable();
        populateFarmsTable();
        populateSensorsTable();
        
        // Définir la dernière connexion
        document.getElementById('last-login').textContent = "Aujourd'hui à " + new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'});
    });

    // Fonction pour basculer entre les interfaces (Admin, Inspecteur, Agriculteur)
    function switchInterface(interfaceType) {
        // Masquer toutes les interfaces
        document.querySelectorAll('.user-interface').forEach(ui => {
            ui.classList.remove('active');
        });
        
        // Masquer tous les menus
        document.querySelectorAll('#sidebar .user-interface').forEach(menu => {
            menu.classList.remove('active');
        });
        
        // Afficher l'interface sélectionnée
        document.getElementById(`${interfaceType}-interface`).classList.add('active');
        document.getElementById(`${interfaceType}-menu`).classList.add('active');
        
        // Mettre à jour le rôle dans l'en-tête
        const roleMap = {
            'admin': 'Super Admin',
            'inspector': 'Inspecteur',
            'farmer': 'Agriculteur'
        };
        document.getElementById('user-role').textContent = roleMap[interfaceType];
        document.getElementById('header-username').textContent = interfaceType === 'admin' ? 'Admin' : 
                                                              interfaceType === 'inspector' ? 'Inspecteur' : 'Agriculteur';
        
        // Afficher la section dashboard par défaut
        showSection(interfaceType, 'dashboard', document.querySelector(`#${interfaceType}-menu a`));
        
        // Fermer le menu utilisateur
        hideUserMenu();
    }

    // Fonction pour afficher une section spécifique
    function showSection(interfaceType, sectionId, clickedElement) {
        // Masquer tous les contenus de section
        document.querySelectorAll(`#${interfaceType}-interface .section-content`).forEach(section => {
            section.classList.remove('active');
        });
        
        // Retirer la classe active de tous les éléments du menu
        document.querySelectorAll(`#${interfaceType}-menu a`).forEach(item => {
            item.classList.remove('active');
        });
        
        // Ajouter la classe active à l'élément cliqué
        clickedElement.classList.add('active');
        
        // Afficher la section correspondante
        document.getElementById(`${interfaceType}-${sectionId}`).classList.add('active');
        document.getElementById(`${interfaceType}-${sectionId}`).classList.add('fade-in');
        
        // Mettre à jour le titre de la page
        const titleMap = {
            'dashboard': 'Tableau de Bord',
            'users': 'Gestion des Utilisateurs',
            'farms': 'Gestion des Exploitations',
            'analytics': 'Analytics & Insights',
            'reports': 'Rapports et Exports',
            'monitoring': 'Monitoring IoT',
            'alerts': 'Centre d\'Alertes',
            'settings': 'Paramètres'
        };
        
        document.getElementById('page-title').textContent = titleMap[sectionId];
        
        // Re-initialiser les graphiques si nécessaire
        if (sectionId === 'dashboard' || sectionId === 'analytics' || sectionId === 'monitoring') {
            setTimeout(initCharts, 300);
        }
        
        // Re-initialiser la carte si nécessaire
        if (sectionId === 'farms') {
            setTimeout(initMap, 300);
        }
    }

    // Fonction pour afficher le menu utilisateur
    function showUserMenu() {
        const userMenu = document.getElementById('userMenu');
        userMenuVisible = !userMenuVisible;
        
        if (userMenuVisible) {
            userMenu.classList.remove('hidden');
            // Masquer le panneau de notification s'il est visible
            hideNotificationPanel();
        } else {
            userMenu.classList.add('hidden');
        }
    }

    // Fonction pour masquer le menu utilisateur
    function hideUserMenu() {
        document.getElementById('userMenu').classList.add('hidden');
        userMenuVisible = false;
    }

    // Fonction pour afficher le panneau de notification
    function showNotificationPanel() {
        const notificationPanel = document.getElementById('notificationPanel');
        notificationPanelVisible = !notificationPanelVisible;
        
        if (notificationPanelVisible) {
            notificationPanel.classList.remove('hidden');
            // Masquer le menu utilisateur s'il est visible
            hideUserMenu();
        } else {
            notificationPanel.classList.add('hidden');
        }
    }

    // Fonction pour masquer le panneau de notification
    function hideNotificationPanel() {
        document.getElementById('notificationPanel').classList.add('hidden');
        notificationPanelVisible = false;
    }

    // Fonction pour réduire/étendre la sidebar
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const toggleIcon = document.getElementById('sidebar-toggle-icon');
        
        sidebarCollapsed = !sidebarCollapsed;
        
        if (sidebarCollapsed) {
            sidebar.classList.add('sidebar-collapsed');
            mainContent.classList.add('main-content-collapsed');
            toggleIcon.classList.remove('fa-chevron-left');
            toggleIcon.classList.add('fa-chevron-right');
            
            // Masquer les textes dans la sidebar
            document.querySelectorAll('.sidebar-text').forEach(el => {
                el.classList.add('hidden');
            });
        } else {
            sidebar.classList.remove('sidebar-collapsed');
            mainContent.classList.remove('main-content-collapsed');
            toggleIcon.classList.remove('fa-chevron-right');
            toggleIcon.classList.add('fa-chevron-left');
            
            // Afficher les textes dans la sidebar
            document.querySelectorAll('.sidebar-text').forEach(el => {
                el.classList.remove('hidden');
            });
        }
    }

    // Fonction pour initialiser les graphiques
    function initCharts() {
        // Graphique de croissance des utilisateurs
        const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
        new Chart(userGrowthCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil'],
                datasets: [{
                    label: 'Nouveaux utilisateurs',
                    data: [12, 19, 15, 27, 34, 42, 48],
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderColor: 'rgba(59, 130, 246, 1)',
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
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Graphique de répartition des exploitations
        const farmDistributionCtx = document.getElementById('farmDistributionChart').getContext('2d');
        new Chart(farmDistributionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Kinshasa', 'Kongo Central', 'Nord-Kivu', 'Sud-Kivu', 'Kwilu'],
                datasets: [{
                    data: [23, 18, 15, 12, 19],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(139, 92, 246, 0.7)',
                        'rgba(20, 184, 166, 0.7)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });

        // Graphique des revenus
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                datasets: [{
                    label: 'Revenus ($)',
                    data: [12000, 19000, 15000, 27000, 22000, 30000],
                    backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    borderRadius: 6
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
                        beginAtZero: true
                    }
                }
            }
        });

        // Graphique d'engagement
        const engagementCtx = document.getElementById('engagementChart').getContext('2d');
        new Chart(engagementCtx, {
            type: 'radar',
            data: {
                labels: ['Visites', 'Pages vues', 'Actions', 'Temps passé', 'Retours'],
                datasets: [{
                    label: 'Engagement',
                    data: [85, 72, 91, 68, 79],
                    backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(16, 185, 129, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        angleLines: {
                            display: true
                        },
                        suggestedMin: 0,
                        suggestedMax: 100
                    }
                }
            }
        });

        // Graphique de performance des cultures
        const cropPerformanceCtx = document.getElementById('cropPerformanceChart').getContext('2d');
        new Chart(cropPerformanceCtx, {
            type: 'bar',
            data: {
                labels: ['Maïs', 'Manioc', 'Haricot', 'Arachide', 'Soja'],
                datasets: [{
                    label: 'Rendement (t/ha)',
                    data: [3.4, 2.8, 3.1, 2.9, 3.0],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(220, 38, 38, 0.7)',
                        'rgba(139, 92, 246, 0.7)',
                        'rgba(20, 184, 166, 0.7)'
                    ],
                    borderRadius: 6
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
                        beginAtZero: true
                    }
                }
            }
        });

        // Graphique régional
        const regionalCtx = document.getElementById('regionalChart').getContext('2d');
        new Chart(regionalCtx, {
            type: 'polarArea',
            data: {
                labels: ['Kinshasa', 'Kongo Central', 'Nord-Kivu', 'Sud-Kivu', 'Kwilu'],
                datasets: [{
                    label: 'Utilisateurs',
                    data: [48, 32, 28, 24, 20],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(220, 38, 38, 0.7)',
                        'rgba(139, 92, 246, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });

        // Graphique en temps réel des capteurs
        const realTimeCtx = document.getElementById('realTimeSensorChart').getContext('2d');
        realTimeChart = new Chart(realTimeCtx, {
            type: 'line',
            data: {
                labels: Array.from({length: 20}, (_, i) => i + 1),
                datasets: [
                    {
                        label: 'Température (°C)',
                        data: Array.from({length: 20}, () => Math.floor(Math.random() * 10) + 22),
                        borderColor: 'rgba(220, 38, 38, 1)',
                        backgroundColor: 'rgba(220, 38, 38, 0.1)',
                        borderWidth: 2,
                        tension: 0.1
                    },
                    {
                        label: 'Humidité (%)',
                        data: Array.from({length: 20}, () => Math.floor(Math.random() * 20) + 50),
                        borderColor: 'rgba(59, 130, 246, 1)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });

        // Mise à jour en temps réel du graphique
        setInterval(() => {
            if (realTimeChart) {
                const now = new Date();
                const time = now.getHours() + ':' + now.getMinutes() + ':' + now.getSeconds();
                
                // Ajouter une nouvelle donnée
                realTimeChart.data.labels.push(time);
                if (realTimeChart.data.labels.length > 20) {
                    realTimeChart.data.labels.shift();
                }
                
                // Mettre à jour les datasets
                realTimeChart.data.datasets.forEach(dataset => {
                    const lastValue = dataset.data[dataset.data.length - 1] || 
                                     (dataset.label.includes('Température') ? 25 : 60;
                    const fluctuation = (Math.random() - 0.5) * 2;
                    const newValue = Math.max(0, lastValue + fluctuation);
                    
                    dataset.data.push(newValue);
                    if (dataset.data.length > 20) {
                        dataset.data.shift();
                    }
                });
                
                realTimeChart.update();
            }
        }, 3000);
    }

    // Fonction pour initialiser la carte
    function initMap() {
        if (map) {
            map.remove();
        }
        
        map = L.map('farmMap').setView([-4.0383, 21.7587], 6); // Centré sur la RDC
        
        // Ajouter une couche de carte de base
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Ajouter des marqueurs pour les exploitations
        farmsData.forEach(farm => {
            // Générer des coordonnées aléatoires pour la démo
            const lat = -4.0383 + (Math.random() - 0.5) * 10;
            const lng = 21.7587 + (Math.random() - 0.5) * 10;
            
            const marker = L.marker([lat, lng]).addTo(map)
                .bindPopup(`<b>${farm.name}</b><br>Propriétaire: ${farm.owner}<br>Superficie: ${farm.area}<br>Cultures: ${farm.crops}`);
            
            // Style différent selon le statut
            if (farm.status === 'pending') {
                marker.setIcon(L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-yellow.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                }));
            } else if (farm.status === 'inactive') {
                marker.setIcon(L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                }));
            }
        });
        
        // Gestion des boutons de vue de la carte
        document.getElementById('satelliteBtn').addEventListener('click', function() {
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
            }).addTo(map);
            this.classList.add('bg-blue-600', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');
            document.getElementById('terrainBtn').classList.add('bg-gray-200', 'text-gray-700');
            document.getElementById('terrainBtn').classList.remove('bg-blue-600', 'text-white');
            document.getElementById('cropBtn').classList.add('bg-gray-200', 'text-gray-700');
            document.getElementById('cropBtn').classList.remove('bg-blue-600', 'text-white');
        });
        
        document.getElementById('terrainBtn').addEventListener('click', function() {
            L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                attribution: 'Map data: &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, <a href="http://viewfinderpanoramas.org">SRTM</a> | Map style: &copy; <a href="https://opentopomap.org">OpenTopoMap</a> (<a href="https://creativecommons.org/licenses/by-sa/3.0/">CC-BY-SA</a>)'
            }).addTo(map);
            this.classList.add('bg-blue-600', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');
            document.getElementById('satelliteBtn').classList.add('bg-gray-200', 'text-gray-700');
            document.getElementById('satelliteBtn').classList.remove('bg-blue-600', 'text-white');
            document.getElementById('cropBtn').classList.add('bg-gray-200', 'text-gray-700');
            document.getElementById('cropBtn').classList.remove('bg-blue-600', 'text-white');
        });
        
        document.getElementById('cropBtn').addEventListener('click', function() {
            // Ici vous pourriez ajouter une couche avec les types de cultures
            // Pour la démo, nous utilisons simplement une couche standard
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            this.classList.add('bg-blue-600', 'text-white');
            this.classList.remove('bg-gray-200', 'text-gray-700');
            document.getElementById('satelliteBtn').classList.add('bg-gray-200', 'text-gray-700');
            document.getElementById('satelliteBtn').classList.remove('bg-blue-600', 'text-white');
            document.getElementById('terrainBtn').classList.add('bg-gray-200', 'text-gray-700');
            document.getElementById('terrainBtn').classList.remove('bg-blue-600', 'text-white');
            
            // Afficher une alerte pour indiquer que c'est une démo
            Swal.fire({
                title: 'Fonctionnalité de démonstration',
                text: 'Dans une application réelle, cette vue afficherait les types de cultures par zone.',
                icon: 'info',
                confirmButtonText: 'OK'
            });
        });
    }

    // Fonction pour remplir le tableau des utilisateurs
    function populateUsersTable() {
        const tableBody = document.getElementById('usersTableBody');
        tableBody.innerHTML = '';
        
        // Calculer les utilisateurs à afficher pour la page actuelle
        const startIndex = (currentPage - 1) * usersPerPage;
        const endIndex = Math.min(startIndex + usersPerPage, usersData.length);
        const usersToShow = usersData.slice(startIndex, endIndex);
        
        // Mettre à jour les informations de pagination
        document.getElementById('showingFrom').textContent = startIndex + 1;
        document.getElementById('showingTo').textContent = endIndex;
        document.getElementById('totalUsers').textContent = usersData.length;
        
        // Désactiver/activer les boutons de pagination
        document.getElementById('prevBtn').disabled = currentPage === 1;
        document.getElementById('nextBtn').disabled = endIndex >= usersData.length;
        
        // Générer les lignes du tableau
        usersToShow.forEach(user => {
            const row = document.createElement('tr');
            
            // Déterminer la couleur du statut
            let statusClass, statusText;
            if (user.status === 'active') {
                statusClass = 'bg-green-100 text-green-800';
                statusText = 'Actif';
            } else if (user.status === 'pending') {
                statusClass = 'bg-yellow-100 text-yellow-800';
                statusText = 'En attente';
            } else {
                statusClass = 'bg-red-100 text-red-800';
                statusText = 'Inactif';
            }
            
            // Déterminer le rôle
            let roleText, roleClass;
            if (user.role === 'admin') {
                roleText = 'Administrateur';
                roleClass = 'bg-red-100 text-red-800';
            } else if (user.role === 'inspector') {
                roleText = 'Inspecteur';
                roleClass = 'bg-blue-100 text-blue-800';
            } else {
                roleText = 'Agriculteur';
                roleClass = 'bg-green-100 text-green-800';
            }
            
            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <input type="checkbox" class="rounded border-gray-300">
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                            <span class="text-blue-800 font-medium">${user.avatar}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">${user.name}</p>
                            <p class="text-sm text-gray-600">${user.email}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${roleClass}">
                        ${roleText}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${user.location}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${user.lastActive}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusClass}">
                        ${statusText}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="editUser(${user.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-900">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
        
        // Mettre à jour les numéros de pagination
        updatePaginationNumbers();
    }

    // Fonction pour remplir le tableau des exploitations
    function populateFarmsTable() {
        const tableBody = document.getElementById('farmsTableBody');
        tableBody.innerHTML = '';
        
        farmsData.forEach(farm => {
            // Déterminer la couleur du statut
            let statusClass, statusText;
            if (farm.status === 'active') {
                statusClass = 'bg-green-100 text-green-800';
                statusText = 'Active';
            } else if (farm.status === 'pending') {
                statusClass = 'bg-yellow-100 text-yellow-800';
                statusText = 'En attente';
            } else {
                statusClass = 'bg-red-100 text-red-800';
                statusText = 'Inactive';
            }
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">
                    ${farm.name}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${farm.owner}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${farm.location}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${farm.area}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${farm.crops}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${farm.yield}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusClass}">
                        ${statusText}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="viewFarm(${farm.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button onclick="editFarm(${farm.id})" class="text-yellow-600 hover:text-yellow-900 mr-3">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="deleteFarm(${farm.id})" class="text-red-600 hover:text-red-900">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
    }

    // Fonction pour remplir le tableau des capteurs
    function populateSensorsTable() {
        const tableBody = document.getElementById('sensorsTableBody');
        tableBody.innerHTML = '';
        
        sensorsData.forEach(sensor => {
            // Déterminer la couleur du statut
            let statusClass, statusText;
            if (sensor.status === 'online') {
                statusClass = 'bg-green-100 text-green-800';
                statusText = 'En ligne';
            } else if (sensor.status === 'low_battery') {
                statusClass = 'bg-yellow-100 text-yellow-800';
                statusText = 'Batterie faible';
            } else {
                statusClass = 'bg-red-100 text-red-800';
                statusText = 'Hors ligne';
            }
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-800">
                    ${sensor.name}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${sensor.type}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${sensor.location}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                    ${sensor.lastReading}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: ${sensor.battery}"></div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusClass}">
                        ${statusText}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button onclick="viewSensor(${sensor.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button onclick="configureSensor(${sensor.id})" class="text-purple-600 hover:text-purple-900">
                        <i class="fas fa-cog"></i>
                    </button>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
    }

    // Fonction pour mettre à jour les numéros de pagination
    function updatePaginationNumbers() {
        const paginationContainer = document.getElementById('paginationNumbers');
        paginationContainer.innerHTML = '';
        
        const totalPages = Math.ceil(usersData.length / usersPerPage);
        const maxVisiblePages = 5;
        let startPage, endPage;
        
        if (totalPages <= maxVisiblePages) {
            startPage = 1;
            endPage = totalPages;
        } else {
            const maxVisibleBeforeCurrent = Math.floor(maxVisiblePages / 2);
            const maxVisibleAfterCurrent = Math.ceil(maxVisiblePages / 2) - 1;
            
            if (currentPage <= maxVisibleBeforeCurrent) {
                startPage = 1;
                endPage = maxVisiblePages;
            } else if (currentPage + maxVisibleAfterCurrent >= totalPages) {
                startPage = totalPages - maxVisiblePages + 1;
                endPage = totalPages;
            } else {
                startPage = currentPage - maxVisibleBeforeCurrent;
                endPage = currentPage + maxVisibleAfterCurrent;
            }
        }
        
        // Bouton pour la première page
        if (startPage > 1) {
            const pageItem = document.createElement('button');
            pageItem.className = `px-3 py-1 text-sm ${1 === currentPage ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'} rounded hover:bg-gray-300`;
            pageItem.textContent = '1';
            pageItem.onclick = () => goToPage(1);
            paginationContainer.appendChild(pageItem);
            
            if (startPage > 2) {
                const ellipsis = document.createElement('span');
                ellipsis.className = 'px-3 py-1 text-sm';
                ellipsis.textContent = '...';
                paginationContainer.appendChild(ellipsis);
            }
        }
        
        // Boutons pour les pages visibles
        for (let i = startPage; i <= endPage; i++) {
            const pageItem = document.createElement('button');
            pageItem.className = `px-3 py-1 text-sm ${i === currentPage ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'} rounded hover:bg-gray-300`;
            pageItem.textContent = i;
            pageItem.onclick = () => goToPage(i);
            paginationContainer.appendChild(pageItem);
        }
        
        // Bouton pour la dernière page
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                const ellipsis = document.createElement('span');
                ellipsis.className = 'px-3 py-1 text-sm';
                ellipsis.textContent = '...';
                paginationContainer.appendChild(ellipsis);
            }
            
            const pageItem = document.createElement('button');
            pageItem.className = `px-3 py-1 text-sm ${totalPages === currentPage ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'} rounded hover:bg-gray-300`;
            pageItem.textContent = totalPages;
            pageItem.onclick = () => goToPage(totalPages);
            paginationContainer.appendChild(pageItem);
        }
    }

    // Fonction pour aller à une page spécifique
    function goToPage(page) {
        currentPage = page;
        populateUsersTable();
    }

    // Fonction pour aller à la page précédente
    function previousPage() {
        if (currentPage > 1) {
            currentPage--;
            populateUsersTable();
        }
    }

    // Fonction pour aller à la page suivante
    function nextPage() {
        const totalPages = Math.ceil(usersData.length / usersPerPage);
        if (currentPage < totalPages) {
            currentPage++;
            populateUsersTable();
        }
    }

    // Fonction pour trier les utilisateurs
    function sortUsers(column) {
        // Changer la direction si c'est la même colonne
        if (currentSort.column === column) {
            currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort.column = column;
            currentSort.direction = 'asc';
        }
        
        // Trier les données
        usersData.sort((a, b) => {
            let valueA = a[column];
            let valueB = b[column];
            
            // Pour le tri par nom
            if (column === 'name') {
                valueA = a.name.toLowerCase();
                valueB = b.name.toLowerCase();
            }
            
            // Pour le tri par rôle
            if (column === 'role') {
                const roleOrder = { 'admin': 1, 'inspector': 2, 'farmer': 3 };
                valueA = roleOrder[a.role];
                valueB = roleOrder[b.role];
            }
            
            // Pour le tri par statut
            if (column === 'status') {
                const statusOrder = { 'active': 1, 'pending': 2, 'inactive': 3 };
                valueA = statusOrder[a.status];
                valueB = statusOrder[b.status];
            }
            
            if (valueA < valueB) {
                return currentSort.direction === 'asc' ? -1 : 1;
            }
            if (valueA > valueB) {
                return currentSort.direction === 'asc' ? 1 : -1;
            }
            return 0;
        });
        
        // Repeupler le tableau
        populateUsersTable();
    }

    // Fonction pour appliquer les filtres des utilisateurs
    function applyUserFilters() {
        const roleFilter = document.getElementById('roleFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;
        const provinceFilter = document.getElementById('provinceFilter').value;
        const searchTerm = document.getElementById('userSearch').value.toLowerCase();
        
        usersData = mockUsers.filter(user => {
            // Filtre par rôle
            if (roleFilter && user.role !== roleFilter) return false;
            
            // Filtre par statut
            if (statusFilter && user.status !== statusFilter) return false;
            
            // Filtre par province (simplifié pour la démo)
            if (provinceFilter) {
                if (provinceFilter === 'kinshasa' && !user.location.includes('Kinshasa')) return false;
                if (provinceFilter === 'kongo-central' && !user.location.includes('Kongo')) return false;
                // Ajouter d'autres provinces si nécessaire
            }
            
            // Filtre de recherche
            if (searchTerm) {
                const searchFields = [user.name, user.email, user.location];
                if (!searchFields.some(field => field.toLowerCase().includes(searchTerm))) {
                    return false;
                }
            }
            
            return true;
        });
        
        // Réinitialiser à la première page
        currentPage = 1;
        populateUsersTable();
        
        // Mettre à jour le compteur
        document.getElementById('userCount').textContent = `${usersData.length} utilisateurs trouvés`;
    }

    // Fonction pour effacer les filtres
    function clearUserFilters() {
        document.getElementById('roleFilter').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('provinceFilter').value = '';
        document.getElementById('userSearch').value = '';
        
        // Réinitialiser les données
        usersData = [...mockUsers];
        currentPage = 1;
        populateUsersTable();
        
        // Mettre à jour le compteur
        document.getElementById('userCount').textContent = `${usersData.length} utilisateurs trouvés`;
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
                // Créer un nouvel utilisateur
                const newUser = {
                    id: mockUsers.length + 1,
                    name: result.value.name,
                    email: result.value.email,
                    role: result.value.role,
                    location: result.value.location,
                    lastActive: "Aujourd'hui " + new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}),
                    status: "active",
                    avatar: result.value.name.charAt(0).toUpperCase()
                };
                
                // Ajouter aux données
                mockUsers.push(newUser);
                usersData = [...mockUsers];
                
                // Repeupler le tableau
                populateUsersTable();
                
                // Afficher une confirmation
                Swal.fire(
                    'Succès!',
                    'L\'utilisateur a été ajouté avec succès.',
                    'success'
                );
            }
        });
    }

    // Fonction pour éditer un utilisateur
    function editUser(userId) {
        const user = mockUsers.find(u => u.id === userId);
        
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
                // Mettre à jour l'utilisateur
                user.name = result.value.name;
                user.email = result.value.email;
                user.role = result.value.role;
                user.status = result.value.status;
                user.location = result.value.location;
                user.avatar = result.value.name.charAt(0).toUpperCase();
                
                // Mettre à jour les données
                usersData = [...mockUsers];
                
                // Repeupler le tableau
                populateUsersTable();
                
                // Afficher une confirmation
                Swal.fire(
                    'Succès!',
                    'L\'utilisateur a été modifié avec succès.',
                    'success'
                );
            }
        });
    }

    // Fonction pour supprimer un utilisateur
    function deleteUser(userId) {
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
                // Supprimer l'utilisateur
                const index = mockUsers.findIndex(u => u.id === userId);
                if (index !== -1) {
                    mockUsers.splice(index, 1);
                }
                
                // Mettre à jour les données
                usersData = [...mockUsers];
                
                // Repeupler le tableau
                populateUsersTable();
                
                // Afficher une confirmation
                Swal.fire(
                    'Supprimé!',
                    'L\'utilisateur a été supprimé.',
                    'success'
                );
            }
        });
    }

    // Fonction pour afficher la modal d'ajout d'exploitation
    function showAddFarmModal() {
        Swal.fire({
            title: 'Ajouter une nouvelle exploitation',
            html: `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'exploitation</label>
                        <input type="text" id="swal-farm-name" class="swal2-input" placeholder="Nom">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Propriétaire</label>
                        <select id="swal-farm-owner" class="swal2-input">
                            ${mockUsers.filter(u => u.role === 'farmer').map(user => 
                                `<option value="${user.id}">${user.name}</option>`
                            ).join('')}
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Localisation</label>
                        <input type="text" id="swal-farm-location" class="swal2-input" placeholder="Localisation">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Superficie (ha)</label>
                        <input type="number" id="swal-farm-area" class="swal2-input" placeholder="Superficie">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cultures principales</label>
                        <input type="text" id="swal-farm-crops" class="swal2-input" placeholder="Cultures (séparées par des virgules)">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rendement (t/ha)</label>
                        <input type="text" id="swal-farm-yield" class="swal2-input" placeholder="Rendement">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select id="swal-farm-status" class="swal2-input">
                            <option value="active">Active</option>
                            <option value="pending">En attente</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            `,
            focusConfirm: false,
            preConfirm: () => {
                return {
                    name: document.getElementById('swal-farm-name').value,
                    ownerId: document.getElementById('swal-farm-owner').value,
                    location: document.getElementById('swal-farm-location').value,
                    area: document.getElementById('swal-farm-area').value + ' ha',
                    crops: document.getElementById('swal-farm-crops').value,
                    yield: document.getElementById('swal-farm-yield').value + ' t/ha',
                    status: document.getElementById('swal-farm-status').value
                };
            },
            showCancelButton: true,
            confirmButtonText: 'Ajouter',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Trouver le propriétaire
                const owner = mockUsers.find(u => u.id == result.value.ownerId);
                
                // Créer une nouvelle exploitation
                const newFarm = {
                    id: mockFarms.length + 1,
                    name: result.value.name,
                    owner: owner ? owner.name : 'Inconnu',
                    location: result.value.location,
                    area: result.value.area,
                    crops: result.value.crops,
                    yield: result.value.yield,
                    status: result.value.status
                };
                
                // Ajouter aux données
                mockFarms.push(newFarm);
                farmsData = [...mockFarms];
                
                // Repeupler le tableau
                populateFarmsTable();
                
                // Re-initialiser la carte
                initMap();
                
                // Afficher une confirmation
                Swal.fire(
                    'Succès!',
                    'L\'exploitation a été ajoutée avec succès.',
                    'success'
                );
            }
        });
    }

    // Fonction pour visualiser une exploitation
    function viewFarm(farmId) {
        const farm = mockFarms.find(f => f.id === farmId);
        
        Swal.fire({
            title: farm.name,
            html: `
                <div class="text-left space-y-2">
                    <p><strong>Propriétaire:</strong> ${farm.owner}</p>
                    <p><strong>Localisation:</strong> ${farm.location}</p>
                    <p><strong>Superficie:</strong> ${farm.area}</p>
                    <p><strong>Cultures:</strong> ${farm.crops}</p>
                    <p><strong>Rendement:</strong> ${farm.yield}</p>
                    <p><strong>Statut:</strong> 
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                            farm.status === 'active' ? 'bg-green-100 text-green-800' : 
                            farm.status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'
                        }">
                            ${farm.status === 'active' ? 'Active' : farm.status === 'pending' ? 'En attente' : 'Inactive'}
                        </span>
                    </p>
                </div>
            `,
            confirmButtonText: 'Fermer'
        });
    }

    // Fonction pour éditer une exploitation
    function editFarm(farmId) {
        const farm = mockFarms.find(f => f.id === farmId);
        const owner = mockUsers.find(u => u.name === farm.owner);
        
        Swal.fire({
            title: 'Modifier l\'exploitation',
            html: `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'exploitation</label>
                        <input type="text" id="swal-farm-name" class="swal2-input" value="${farm.name}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Propriétaire</label>
                        <select id="swal-farm-owner" class="swal2-input">
                            ${mockUsers.filter(u => u.role === 'farmer').map(user => 
                                `<option value="${user.id}" ${owner && user.id === owner.id ? 'selected' : ''}>${user.name}</option>`
                            ).join('')}
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Localisation</label>
                        <input type="text" id="swal-farm-location" class="swal2-input" value="${farm.location}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Superficie (ha)</label>
                        <input type="number" id="swal-farm-area" class="swal2-input" value="${farm.area.split(' ')[0]}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cultures principales</label>
                        <input type="text" id="swal-farm-crops" class="swal2-input" value="${farm.crops}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rendement (t/ha)</label>
                        <input type="text" id="swal-farm-yield" class="swal2-input" value="${farm.yield.split(' ')[0]}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                        <select id="swal-farm-status" class="swal2-input">
                            <option value="active" ${farm.status === 'active' ? 'selected' : ''}>Active</option>
                            <option value="pending" ${farm.status === 'pending' ? 'selected' : ''}>En attente</option>
                            <option value="inactive" ${farm.status === 'inactive' ? 'selected' : ''}>Inactive</option>
                        </select>
                    </div>
                </div>
            `,
            focusConfirm: false,
            preConfirm: () => {
                return {
                    name: document.getElementById('swal-farm-name').value,
                    ownerId: document.getElementById('swal-farm-owner').value,
                    location: document.getElementById('swal-farm-location').value,
                    area: document.getElementById('swal-farm-area').value + ' ha',
                    crops: document.getElementById('swal-farm-crops').value,
                    yield: document.getElementById('swal-farm-yield').value + ' t/ha',
                    status: document.getElementById('swal-farm-status').value
                };
            },
            showCancelButton: true,
            confirmButtonText: 'Enregistrer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Trouver le propriétaire
                const owner = mockUsers.find(u => u.id == result.value.ownerId);
                
                // Mettre à jour l'exploitation
                farm.name = result.value.name;
                farm.owner = owner ? owner.name : 'Inconnu';
                farm.location = result.value.location;
                farm.area = result.value.area;
                farm.crops = result.value.crops;
                farm.yield = result.value.yield;
                farm.status = result.value.status;
                
                // Mettre à jour les données
                farmsData = [...mockFarms];
                
                // Repeupler le tableau
                populateFarmsTable();
                
                // Re-initialiser la carte
                initMap();
                
                // Afficher une confirmation
                Swal.fire(
                    'Succès!',
                    'L\'exploitation a été modifiée avec succès.',
                    'success'
                );
            }
        });
    }

    // Fonction pour supprimer une exploitation
    function deleteFarm(farmId) {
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
                // Supprimer l'exploitation
                const index = mockFarms.findIndex(f => f.id === farmId);
                if (index !== -1) {
                    mockFarms.splice(index, 1);
                }
                
                // Mettre à jour les données
                farmsData = [...mockFarms];
                
                // Repeupler le tableau
                populateFarmsTable();
                
                // Re-initialiser la carte
                initMap();
                
                // Afficher une confirmation
                Swal.fire(
                    'Supprimé!',
                    'L\'exploitation a été supprimée.',
                    'success'
                );
            }
        });
    }

    // Fonction pour visualiser un capteur
    function viewSensor(sensorId) {
        const sensor = mockSensors.find(s => s.id === sensorId);
        
        Swal.fire({
            title: sensor.name,
            html: `
                <div class="text-left space-y-2">
                    <p><strong>Type:</strong> ${sensor.type}</p>
                    <p><strong>Localisation:</strong> ${sensor.location}</p>
                    <p><strong>Dernière mesure:</strong> ${sensor.lastReading}</p>
                    <p><strong>Niveau de batterie:</strong> ${sensor.battery}</p>
                    <p><strong>Statut:</strong> 
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                            sensor.status === 'online' ? 'bg-green-100 text-green-800' : 
                            sensor.status === 'low_battery' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'
                        }">
                            ${sensor.status === 'online' ? 'En ligne' : sensor.status === 'low_battery' ? 'Batterie faible' : 'Hors ligne'}
                        </span>
                    </p>
                </div>
            `,
            confirmButtonText: 'Fermer'
        });
    }

    // Fonction pour configurer un capteur
    function configureSensor(sensorId) {
        const sensor = mockSensors.find(s => s.id === sensorId);
        
        Swal.fire({
            title: 'Configurer le capteur',
            html: `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom du capteur</label>
                        <input type="text" id="swal-sensor-name" class="swal2-input" value="${sensor.name}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select id="swal-sensor-type" class="swal2-input">
                            <option value="Humidité" ${sensor.type === 'Humidité' ? 'selected' : ''}>Humidité</option>
                            <option value="Température" ${sensor.type === 'Température' ? 'selected' : ''}>Température</option>
                            <option value="pH" ${sensor.type === 'pH' ? 'selected' : ''}>pH</option>
                            <option value="Pluie" ${sensor.type === 'Pluie' ? 'selected' : ''}>Pluie</option>
                            <option value="Météo" ${sensor.type === 'Météo' ? 'selected' : ''}>Météo</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Localisation</label>
                        <input type="text" id="swal-sensor-location" class="swal2-input" value="${sensor.location}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fréquence de mise à jour (minutes)</label>
                        <input type="number" id="swal-sensor-frequency" class="swal2-input" value="15">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Seuil d'alerte</label>
                        <input type="text" id="swal-sensor-threshold" class="swal2-input" placeholder="Définir un seuil">
                    </div>
                </div>
            `,
            focusConfirm: false,
            preConfirm: () => {
                return {
                    name: document.getElementById('swal-sensor-name').value,
                    type: document.getElementById('swal-sensor-type').value,
                    location: document.getElementById('swal-sensor-location').value,
                    frequency: document.getElementById('swal-sensor-frequency').value,
                    threshold: document.getElementById('swal-sensor-threshold').value
                };
            },
            showCancelButton: true,
            confirmButtonText: 'Enregistrer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Mettre à jour le capteur
                sensor.name = result.value.name;
                sensor.type = result.value.type;
                sensor.location = result.value.location;
                
                // Mettre à jour les données
                sensorsData = [...mockSensors];
                
                // Repeupler le tableau
                populateSensorsTable();
                
                // Afficher une confirmation
                Swal.fire(
                    'Succès!',
                    'Le capteur a été configuré avec succès.',
                    'success'
                );
            }
        });
    }

    // Fonction pour exporter les données des utilisateurs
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
                // Simuler un téléchargement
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

    // Fonction pour exporter les données des capteurs
    function exportSensorData() {
        Swal.fire({
            title: 'Exporter les données des capteurs',
            html: `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Format</label>
                        <select id="swal-export-format" class="swal2-input">
                            <option value="excel">Excel (.xlsx)</option>
                            <option value="csv">CSV</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Période</label>
                        <select id="swal-export-period" class="swal2-input">
                            <option value="7days">7 derniers jours</option>
                            <option value="30days">30 derniers jours</option>
                            <option value="custom">Personnalisée</option>
                        </select>
                    </div>
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Exporter',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Simuler un téléchargement
                setTimeout(() => {
                    Swal.fire(
                        'Export réussi!',
                        'Les données des capteurs ont été exportées.',
                        'success'
                    );
                }, 1500);
            }
        });
    }

    // Fonction pour générer un rapport
    function generateReport(type, format) {
        let title, text;
        
        if (type === 'users') {
            title = 'Rapport Utilisateurs';
            text = 'Génération du rapport utilisateurs...';
        } else if (type === 'farms') {
            title = 'Rapport Exploitations';
            text = 'Génération du rapport des exploitations...';
        } else if (type === 'financial') {
            title = 'Rapport Financier';
            text = 'Génération du rapport financier...';
        } else {
            title = 'Rapport Général';
            text = 'Génération du rapport...';
        }
        
        Swal.fire({
            title: title,
            html: `
                <div class="text-center">
                    <p class="mb-4">${text}</p>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div id="report-progress" class="bg-blue-600 h-2.5 rounded-full" style="width: 0%"></div>
                    </div>
                    <p class="mt-2 text-sm text-gray-500" id="report-status">Préparation des données...</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });
        
        // Simuler la progression
        let progress = 0;
        const progressInterval = setInterval(() => {
            progress += Math.floor(Math.random() * 15) + 5;
            if (progress > 100) progress = 100;
            
            document.getElementById('report-progress').style.width = `${progress}%`;
            
            if (progress < 30) {
                document.getElementById('report-status').textContent = 'Préparation des données...';
            } else if (progress < 70) {
                document.getElementById('report-status').textContent = 'Analyse des informations...';
            } else {
                document.getElementById('report-status').textContent = 'Finalisation du rapport...';
            }
            
            if (progress === 100) {
                clearInterval(progressInterval);
                setTimeout(() => {
                    Swal.fire(
                        'Rapport prêt!',
                        `Le rapport ${title.toLowerCase()} au format ${format.toUpperCase()} a été généré.`,
                        'success'
                    );
                }, 500);
            }
        }, 300);
    }

    // Fonction pour générer un rapport personnalisé
    function generateCustomReport() {
        const format = document.querySelector('input[name="format"]:checked').value;
        
        Swal.fire({
            title: 'Génération du rapport personnalisé',
            html: `
                <div class="text-center">
                    <p class="mb-4">Préparation de votre rapport...</p>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div id="custom-report-progress" class="bg-blue-600 h-2.5 rounded-full" style="width: 0%"></div>
                    </div>
                    <p class="mt-2 text-sm text-gray-500" id="custom-report-status">Initialisation...</p>
                </div>
            `,
            showConfirmButton: false,
            allowOutsideClick: false
        });
        
        // Simuler la progression
        let progress = 0;
        const progressInterval = setInterval(() => {
            progress += Math.floor(Math.random() * 10) + 5;
            if (progress > 100) progress = 100;
            
            document.getElementById('custom-report-progress').style.width = `${progress}%`;
            
            if (progress < 40) {
                document.getElementById('custom-report-status').textContent = 'Collecte des données...';
            } else if (progress < 80) {
                document.getElementById('custom-report-status').textContent = 'Formatage du rapport...';
            } else {
                document.getElementById('custom-report-status').textContent = 'Export au format ' + format.toUpperCase();
            }
            
            if (progress === 100) {
                clearInterval(progressInterval);
                setTimeout(() => {
                    Swal.fire(
                        'Rapport personnalisé prêt!',
                        'Votre rapport a été généré avec succès.',
                        'success'
                    );
                }, 500);
            }
        }, 400);
    }

    // Fonction pour programmer un rapport
    function scheduleReport() {
        Swal.fire({
            title: 'Programmer un rapport',
            html: `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type de rapport</label>
                        <select id="swal-report-type" class="swal2-input">
                            <option value="users">Utilisateurs</option>
                            <option value="farms">Exploitations</option>
                            <option value="financial">Financier</option>
                            <option value="analytics">Analytics</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fréquence</label>
                        <select id="swal-report-frequency" class="swal2-input">
                            <option value="daily">Quotidien</option>
                            <option value="weekly">Hebdomadaire</option>
                            <option value="monthly">Mensuel</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Heure d'envoi</label>
                        <input type="time" id="swal-report-time" class="swal2-input" value="08:00">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Destinataires</label>
                        <input type="text" id="swal-report-recipients" class="swal2-input" placeholder="Emails (séparés par des virgules)">
                    </div>
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Programmer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire(
                    'Programmé!',
                    'Le rapport a été programmé avec succès.',
                    'success'
                );
            }
        });
    }

    // Fonction pour créer une alerte personnalisée
    function createCustomAlert() {
        Swal.fire({
            title: 'Créer une nouvelle alerte',
            html: `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Titre de l'alerte</label>
                        <input type="text" id="swal-alert-title" class="swal2-input" placeholder="Titre">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select id="swal-alert-type" class="swal2-input">
                            <option value="critical">Critique</option>
                            <option value="warning">Avertissement</option>
                            <option value="info">Information</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                        <textarea id="swal-alert-message" class="swal2-input" placeholder="Message détaillé" rows="3"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Destinataires</label>
                        <select id="swal-alert-recipients" class="swal2-input" multiple>
                            <option value="all" selected>Tous les utilisateurs</option>
                            <option value="admins">Administrateurs</option>
                            <option value="inspectors">Inspecteurs</option>
                            <option value="farmers">Agriculteurs</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Déclenchement</label>
                        <select id="swal-alert-trigger" class="swal2-input">
                            <option value="immediate">Immédiat</option>
                            <option value="scheduled">Programmé</option>
                        </select>
                    </div>
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Créer',
            cancelButtonText: 'Annuler',
            didOpen: () => {
                // Initialiser le select multiple
                const select = document.getElementById('swal-alert-recipients');
                select.size = 4;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire(
                    'Alerte créée!',
                    'La nouvelle alerte a été configurée avec succès.',
                    'success'
                );
            }
        });
    }

    // Fonction pour gérer les règles d'alerte
    function manageAlertRules() {
        Swal.fire({
            title: 'Gestion des règles d\'alerte',
            html: `
                <div class="text-left max-h-96 overflow-y-auto">
                    <div class="p-4 border-b border-gray-200">
                        <h4 class="font-medium text-gray-800 mb-2">Règles actives</h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">Température critique</p>
                                    <p class="text-sm text-gray-600">Seuil: > 35°C ou < 5°C</p>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">Humidité faible</p>
                                    <p class="text-sm text-gray-600">Seuil: < 30% pendant 2h</p>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">Batterie faible</p>
                                    <p class="text-sm text-gray-600">Seuil: < 20%</p>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <button onclick="addNewAlertRule()" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <i class="fas fa-plus mr-2"></i>Ajouter une nouvelle règle
                        </button>
                    </div>
                </div>
            `,
            showConfirmButton: false,
            showCloseButton: true
        });
    }

    // Fonction pour ajouter une nouvelle règle d'alerte
    function addNewAlertRule() {
        Swal.fire({
            title: 'Nouvelle règle d\'alerte',
            html: `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la règle</label>
                        <input type="text" id="swal-rule-name" class="swal2-input" placeholder="Nom descriptif">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type de capteur</label>
                        <select id="swal-rule-sensor-type" class="swal2-input">
                            <option value="temperature">Température</option>
                            <option value="humidity">Humidité</option>
                            <option value="ph">pH</option>
                            <option value="rain">Pluie</option>
                            <option value="battery">Batterie</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                        <div class="grid grid-cols-3 gap-2">
                            <select id="swal-rule-operator" class="swal2-input">
                                <option value=">">Supérieur à</option>
                                <option value="<">Inférieur à</option>
                                <option value="=">Égal à</option>
                                <option value="!=">Différent de</option>
                            </select>
                            <input type="text" id="swal-rule-value" class="swal2-input" placeholder="Valeur">
                            <select id="swal-rule-unit" class="swal2-input">
                                <option value="°C">°C</option>
                                <option value="%">%</option>
                                <option value="pH">pH</option>
                                <option value="mm">mm</option>
                                <option value="hours">heures</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Durée (pour déclenchement)</label>
                        <input type="text" id="swal-rule-duration" class="swal2-input" placeholder="Ex: 2 pour 2 heures">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Niveau d'alerte</label>
                        <select id="swal-rule-level" class="swal2-input">
                            <option value="critical">Critique</option>
                            <option value="warning">Avertissement</option>
                            <option value="info">Information</option>
                        </select>
                    </div>
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Enregistrer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire(
                    'Règle ajoutée!',
                    'La nouvelle règle d\'alerte a été enregistrée.',
                    'success'
                );
            }
        });
    }

    // Fonction pour afficher la vue carte
    function showMapView() {
        // Dans une application réelle, cela pourrait basculer vers une vue carte plus détaillée
        Swal.fire({
            title: 'Vue Carte',
            text: 'Cette fonctionnalité afficherait une vue cartographique avancée des exploitations.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }

    // Fonction pour exporter les analytics
    function exportAnalytics() {
        Swal.fire({
            title: 'Exporter les données analytiques',
            html: `
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Format</label>
                        <select id="swal-analytics-format" class="swal2-input">
                            <option value="excel">Excel (.xlsx)</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Période</label>
                        <select id="swal-analytics-period" class="swal2-input">
                            <option value="7days">7 derniers jours</option>
                            <option value="month">Ce mois</option>
                            <option value="quarter">Ce trimestre</option>
                            <option value="year">Cette année</option>
                        </select>
                    </div>
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Exporter',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Simuler un téléchargement
                setTimeout(() => {
                    Swal.fire(
                        'Export réussi!',
                        'Les données analytiques ont été exportées.',
                        'success'
                    );
                }, 1500);
            }
        });
    }

    // Gestion des clics en dehors des menus pour les fermer
    document.addEventListener('click', function(event) {
        const userMenu = document.getElementById('userMenu');
        const notificationPanel = document.getElementById('notificationPanel');
        const userMenuButton = document.querySelector('[onclick="showUserMenu()"]');
        const notificationButton = document.querySelector('[onclick="showNotificationPanel()"]');
        
        // Fermer le menu utilisateur si on clique ailleurs
        if (userMenu && !userMenu.contains(event.target) {
            if (userMenuButton && !userMenuButton.contains(event.target)) {
                hideUserMenu();
            }
        }
        
        // Fermer le panneau de notification si on clique ailleurs
        if (notificationPanel && !notificationPanel.contains(event.target)) {
            if (notificationButton && !notificationButton.contains(event.target)) {
                hideNotificationPanel();
            }
        }
    });
</script>