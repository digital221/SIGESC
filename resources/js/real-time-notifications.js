/**
 * SIGESC - Système de Notifications Temps Réel Avancé
 * Optimisations de classe mondiale pour l'expérience utilisateur
 */

class SIGESCNotificationSystem {
    constructor() {
        this.socket = null;
        this.reconnectAttempts = 0;
        this.maxReconnectAttempts = 5;
        this.reconnectDelay = 1000;
        this.notifications = [];
        this.unreadCount = 0;
        this.isInitialized = false;
        
        this.init();
    }

    /**
     * Initialisation du système de notifications
     */
    init() {
        this.createNotificationContainer();
        this.bindEvents();
        this.loadStoredNotifications();
        this.connectWebSocket();
        this.startPeriodicSync();
        this.isInitialized = true;
        
        console.log('🔔 SIGESC Notification System initialized');
    }

    /**
     * Création du conteneur de notifications avancé
     */
    createNotificationContainer() {
        if (document.getElementById('sigesc-notification-container')) return;

        const container = document.createElement('div');
        container.id = 'sigesc-notification-container';
        container.className = 'sigesc-notification-container';
        container.innerHTML = `
            <div class="notification-header">
                <h6 class="mb-0">
                    <i class="mdi mdi-bell-outline me-2"></i>
                    Notifications SIGESC
                    <span class="badge bg-primary ms-2" id="notification-count">0</span>
                </h6>
                <div class="notification-actions">
                    <button class="btn btn-sm btn-outline-primary" onclick="sigescNotifications.markAllAsRead()">
                        <i class="mdi mdi-check-all"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="sigescNotifications.clearAll()">
                        <i class="mdi mdi-delete-outline"></i>
                    </button>
                </div>
            </div>
            <div class="notification-list" id="notification-list">
                <div class="notification-empty">
                    <i class="mdi mdi-bell-sleep-outline mdi-48px text-muted"></i>
                    <p class="text-muted">Aucune notification</p>
                </div>
            </div>
        `;

        // Styles CSS avancés
        const styles = document.createElement('style');
        styles.textContent = `
            .sigesc-notification-container {
                position: fixed;
                top: 80px;
                right: 20px;
                width: 380px;
                max-height: 600px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.12);
                border: 1px solid rgba(0,0,0,0.08);
                z-index: 9999;
                display: none;
                overflow: hidden;
                backdrop-filter: blur(10px);
            }
            
            .notification-header {
                padding: 16px 20px;
                border-bottom: 1px solid rgba(0,0,0,0.08);
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
            }
            
            .notification-list {
                max-height: 500px;
                overflow-y: auto;
                padding: 8px 0;
            }
            
            .notification-item {
                padding: 12px 20px;
                border-bottom: 1px solid rgba(0,0,0,0.05);
                cursor: pointer;
                transition: all 0.3s ease;
                position: relative;
            }
            
            .notification-item:hover {
                background: rgba(102, 126, 234, 0.05);
            }
            
            .notification-item.unread {
                background: rgba(102, 126, 234, 0.02);
                border-left: 3px solid #667eea;
            }
            
            .notification-item.unread::before {
                content: '';
                position: absolute;
                top: 50%;
                right: 20px;
                width: 8px;
                height: 8px;
                background: #667eea;
                border-radius: 50%;
                transform: translateY(-50%);
            }
            
            .notification-content {
                display: flex;
                align-items: flex-start;
                gap: 12px;
            }
            
            .notification-icon {
                width: 40px;
                height: 40px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                flex-shrink: 0;
            }
            
            .notification-text {
                flex: 1;
                min-width: 0;
            }
            
            .notification-title {
                font-weight: 600;
                margin-bottom: 4px;
                color: #2c3e50;
            }
            
            .notification-message {
                font-size: 14px;
                color: #7f8c8d;
                line-height: 1.4;
            }
            
            .notification-time {
                font-size: 12px;
                color: #bdc3c7;
                margin-top: 4px;
            }
            
            .notification-empty {
                text-align: center;
                padding: 40px 20px;
            }
            
            .notification-toast {
                position: fixed;
                top: 20px;
                right: 20px;
                min-width: 300px;
                background: white;
                border-radius: 8px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                border-left: 4px solid #667eea;
                padding: 16px;
                z-index: 10000;
                transform: translateX(400px);
                transition: transform 0.3s ease;
            }
            
            .notification-toast.show {
                transform: translateX(0);
            }
            
            .notification-toast.success {
                border-left-color: #27ae60;
            }
            
            .notification-toast.warning {
                border-left-color: #f39c12;
            }
            
            .notification-toast.error {
                border-left-color: #e74c3c;
            }
        `;
        
        document.head.appendChild(styles);
        document.body.appendChild(container);
    }

    /**
     * Liaison des événements
     */
    bindEvents() {
        // Clic sur l'icône de notification dans la navbar
        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-notification-toggle]')) {
                e.preventDefault();
                this.toggleNotificationPanel();
            }
        });

        // Fermeture du panel en cliquant à l'extérieur
        document.addEventListener('click', (e) => {
            const container = document.getElementById('sigesc-notification-container');
            const toggle = document.querySelector('[data-notification-toggle]');
            
            if (container && container.style.display === 'block' && 
                !container.contains(e.target) && !toggle?.contains(e.target)) {
                this.hideNotificationPanel();
            }
        });

        // Raccourcis clavier
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.key === 'n') {
                e.preventDefault();
                this.toggleNotificationPanel();
            }
        });
    }

    /**
     * Connexion WebSocket pour les notifications temps réel
     */
    connectWebSocket() {
        if (typeof window.Echo !== 'undefined') {
            // Laravel Echo avec Pusher/Socket.io
            window.Echo.private(`user.${window.userId}`)
                .notification((notification) => {
                    this.handleRealTimeNotification(notification);
                });
                
            window.Echo.channel('sigesc-global')
                .listen('SystemNotification', (e) => {
                    this.handleSystemNotification(e);
                });
        } else {
            // Fallback avec polling
            console.log('📡 WebSocket not available, using polling fallback');
        }
    }

    /**
     * Gestion des notifications temps réel
     */
    handleRealTimeNotification(notification) {
        const notificationData = {
            id: notification.id || Date.now(),
            type: notification.type || 'info',
            title: notification.title || 'Nouvelle notification',
            message: notification.message || '',
            module: notification.module || 'system',
            timestamp: new Date(),
            read: false,
            priority: notification.priority || 'normal'
        };

        this.addNotification(notificationData);
        this.showToast(notificationData);
        this.playNotificationSound(notificationData.priority);
    }

    /**
     * Ajout d'une notification
     */
    addNotification(notification) {
        this.notifications.unshift(notification);
        
        // Limiter à 100 notifications
        if (this.notifications.length > 100) {
            this.notifications = this.notifications.slice(0, 100);
        }
        
        if (!notification.read) {
            this.unreadCount++;
        }
        
        this.updateUI();
        this.saveToStorage();
    }

    /**
     * Affichage du toast de notification
     */
    showToast(notification) {
        const toast = document.createElement('div');
        toast.className = `notification-toast ${notification.type}`;
        toast.innerHTML = `
            <div class="d-flex align-items-start">
                <div class="notification-icon ${this.getIconClass(notification.type)} me-3">
                    <i class="${this.getIcon(notification.type)}"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1">${notification.title}</h6>
                    <p class="mb-0 text-muted">${notification.message}</p>
                </div>
                <button class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        document.body.appendChild(toast);
        
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }

    /**
     * Son de notification
     */
    playNotificationSound(priority = 'normal') {
        if (!this.shouldPlaySound()) return;

        const audio = new Audio();
        switch (priority) {
            case 'high':
                audio.src = '/assets/sounds/notification-urgent.mp3';
                break;
            case 'critical':
                audio.src = '/assets/sounds/notification-critical.mp3';
                break;
            default:
                audio.src = '/assets/sounds/notification-default.mp3';
        }
        
        audio.volume = 0.3;
        audio.play().catch(() => {
            // Silently fail if audio can't play
        });
    }

    /**
     * Mise à jour de l'interface utilisateur
     */
    updateUI() {
        this.updateNotificationBadge();
        this.updateNotificationList();
    }

    /**
     * Mise à jour du badge de notification
     */
    updateNotificationBadge() {
        const badges = document.querySelectorAll('[data-notification-count]');
        badges.forEach(badge => {
            badge.textContent = this.unreadCount;
            badge.style.display = this.unreadCount > 0 ? 'inline' : 'none';
        });

        const countElement = document.getElementById('notification-count');
        if (countElement) {
            countElement.textContent = this.unreadCount;
        }
    }

    /**
     * Mise à jour de la liste des notifications
     */
    updateNotificationList() {
        const listElement = document.getElementById('notification-list');
        if (!listElement) return;

        if (this.notifications.length === 0) {
            listElement.innerHTML = `
                <div class="notification-empty">
                    <i class="mdi mdi-bell-sleep-outline mdi-48px text-muted"></i>
                    <p class="text-muted">Aucune notification</p>
                </div>
            `;
            return;
        }

        listElement.innerHTML = this.notifications.map(notification => `
            <div class="notification-item ${notification.read ? '' : 'unread'}" 
                 onclick="sigescNotifications.markAsRead('${notification.id}')"
                 data-notification-id="${notification.id}">
                <div class="notification-content">
                    <div class="notification-icon ${this.getIconClass(notification.type)}">
                        <i class="${this.getIcon(notification.type)}"></i>
                    </div>
                    <div class="notification-text">
                        <div class="notification-title">${notification.title}</div>
                        <div class="notification-message">${notification.message}</div>
                        <div class="notification-time">${this.formatTime(notification.timestamp)}</div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    /**
     * Marquer une notification comme lue
     */
    markAsRead(notificationId) {
        const notification = this.notifications.find(n => n.id == notificationId);
        if (notification && !notification.read) {
            notification.read = true;
            this.unreadCount = Math.max(0, this.unreadCount - 1);
            this.updateUI();
            this.saveToStorage();
        }
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    markAllAsRead() {
        this.notifications.forEach(notification => {
            notification.read = true;
        });
        this.unreadCount = 0;
        this.updateUI();
        this.saveToStorage();
    }

    /**
     * Effacer toutes les notifications
     */
    clearAll() {
        this.notifications = [];
        this.unreadCount = 0;
        this.updateUI();
        this.saveToStorage();
    }

    /**
     * Basculer l'affichage du panel de notifications
     */
    toggleNotificationPanel() {
        const container = document.getElementById('sigesc-notification-container');
        if (container.style.display === 'block') {
            this.hideNotificationPanel();
        } else {
            this.showNotificationPanel();
        }
    }

    /**
     * Afficher le panel de notifications
     */
    showNotificationPanel() {
        const container = document.getElementById('sigesc-notification-container');
        container.style.display = 'block';
        container.style.animation = 'slideInRight 0.3s ease';
    }

    /**
     * Masquer le panel de notifications
     */
    hideNotificationPanel() {
        const container = document.getElementById('sigesc-notification-container');
        container.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            container.style.display = 'none';
        }, 300);
    }

    /**
     * Utilitaires
     */
    getIcon(type) {
        const icons = {
            'success': 'mdi mdi-check-circle',
            'warning': 'mdi mdi-alert-circle',
            'error': 'mdi mdi-close-circle',
            'info': 'mdi mdi-information',
            'card': 'mdi mdi-credit-card',
            'visa': 'mdi mdi-airplane',
            'civil': 'mdi mdi-file-document',
            'election': 'mdi mdi-vote',
            'system': 'mdi mdi-cog'
        };
        return icons[type] || icons['info'];
    }

    getIconClass(type) {
        const classes = {
            'success': 'bg-success text-white',
            'warning': 'bg-warning text-white',
            'error': 'bg-danger text-white',
            'info': 'bg-info text-white',
            'card': 'bg-primary text-white',
            'visa': 'bg-secondary text-white',
            'civil': 'bg-dark text-white',
            'election': 'bg-purple text-white',
            'system': 'bg-light text-dark'
        };
        return classes[type] || classes['info'];
    }

    formatTime(timestamp) {
        const now = new Date();
        const time = new Date(timestamp);
        const diff = now - time;
        
        if (diff < 60000) return 'À l\'instant';
        if (diff < 3600000) return `${Math.floor(diff / 60000)}m`;
        if (diff < 86400000) return `${Math.floor(diff / 3600000)}h`;
        return time.toLocaleDateString('fr-FR');
    }

    shouldPlaySound() {
        return localStorage.getItem('sigesc_notification_sound') !== 'false';
    }

    /**
     * Persistance des données
     */
    saveToStorage() {
        localStorage.setItem('sigesc_notifications', JSON.stringify({
            notifications: this.notifications.slice(0, 50), // Garder seulement les 50 dernières
            unreadCount: this.unreadCount
        }));
    }

    loadStoredNotifications() {
        const stored = localStorage.getItem('sigesc_notifications');
        if (stored) {
            try {
                const data = JSON.parse(stored);
                this.notifications = data.notifications || [];
                this.unreadCount = data.unreadCount || 0;
                this.updateUI();
            } catch (e) {
                console.warn('Failed to load stored notifications:', e);
            }
        }
    }

    /**
     * Synchronisation périodique
     */
    startPeriodicSync() {
        setInterval(() => {
            this.syncWithServer();
        }, 30000); // Sync toutes les 30 secondes
    }

    async syncWithServer() {
        try {
            const response = await fetch('/api/notifications/sync', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Accept': 'application/json'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                // Traiter les nouvelles notifications
                data.notifications?.forEach(notification => {
                    if (!this.notifications.find(n => n.id === notification.id)) {
                        this.handleRealTimeNotification(notification);
                    }
                });
            }
        } catch (error) {
            console.warn('Notification sync failed:', error);
        }
    }

    /**
     * API publique pour les modules
     */
    notify(type, title, message, options = {}) {
        const notification = {
            id: Date.now(),
            type,
            title,
            message,
            module: options.module || 'system',
            timestamp: new Date(),
            read: false,
            priority: options.priority || 'normal'
        };

        this.addNotification(notification);
        this.showToast(notification);
        
        if (options.sound !== false) {
            this.playNotificationSound(notification.priority);
        }
    }
}

// Initialisation globale
window.sigescNotifications = new SIGESCNotificationSystem();

// API simplifiée pour les modules
window.notify = (type, title, message, options) => {
    window.sigescNotifications.notify(type, title, message, options);
};

// Animations CSS
const animationStyles = document.createElement('style');
animationStyles.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    
    .bg-purple {
        background-color: #6f42c1 !important;
    }
`;
document.head.appendChild(animationStyles);

console.log('🚀 SIGESC Advanced Notification System loaded');
