/**
 * SIGESC - Utilitaires pour le système de recherche globale
 * Méthodes utilitaires conformes au template Materio
 */

// Extension du système de recherche globale
if (window.sigescSearch) {
    // Méthodes utilitaires manquantes
    Object.assign(window.sigescSearch, {
        /**
         * Mise en surbrillance des termes de recherche
         */
        highlightQuery(text, query) {
            if (!query) return text;
            const regex = new RegExp(`(${query})`, 'gi');
            return text.replace(regex, '<mark>$1</mark>');
        },

        /**
         * Icônes des modules conformes à Materio
         */
        getModuleIcon(module) {
            const icons = {
                'cards': 'mdi mdi-credit-card',
                'visas': 'mdi mdi-airplane',
                'civil': 'mdi mdi-file-document',
                'legalization': 'mdi mdi-certificate',
                'certificates': 'mdi mdi-medal',
                'elections': 'mdi mdi-vote',
                'appointments': 'mdi mdi-calendar',
                'social': 'mdi mdi-account-group',
                'ged': 'mdi mdi-folder-multiple',
                'passports': 'mdi mdi-passport',
                'birth-records': 'mdi mdi-baby',
                'system': 'mdi mdi-cog'
            };
            return icons[module] || icons['system'];
        },

        /**
         * Classes CSS des modules conformes à Materio
         */
        getModuleClass(module) {
            const classes = {
                'cards': 'bg-primary text-white',
                'visas': 'bg-info text-white',
                'civil': 'bg-success text-white',
                'legalization': 'bg-warning text-white',
                'certificates': 'bg-secondary text-white',
                'elections': 'bg-danger text-white',
                'appointments': 'bg-dark text-white',
                'social': 'bg-purple text-white',
                'ged': 'bg-orange text-white',
                'passports': 'bg-indigo text-white',
                'birth-records': 'bg-pink text-white',
                'system': 'bg-light text-dark'
            };
            return classes[module] || classes['system'];
        },

        /**
         * Classes CSS des statuts conformes à Materio
         */
        getStatusClass(status) {
            const classes = {
                'pending': 'bg-warning text-dark',
                'processing': 'bg-info text-white',
                'completed': 'bg-success text-white',
                'rejected': 'bg-danger text-white',
                'draft': 'bg-secondary text-white',
                'approved': 'bg-primary text-white',
                'cancelled': 'bg-dark text-white'
            };
            return classes[status] || classes['pending'];
        },

        /**
         * Formatage des dates
         */
        formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diff = now - date;
            
            if (diff < 86400000) { // Moins de 24h
                return date.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            } else if (diff < 604800000) { // Moins de 7 jours
                return date.toLocaleDateString('fr-FR', { weekday: 'short' });
            } else {
                return date.toLocaleDateString('fr-FR');
            }
        },

        /**
         * Affichage des erreurs
         */
        showError(message) {
            console.error('Search error:', message);
            // Afficher une notification d'erreur
            if (window.notify) {
                window.notify('error', 'Erreur de recherche', message);
            }
        },

        /**
         * Construction de l'index de recherche local
         */
        buildSearchIndex() {
            // Index local pour la recherche rapide
            this.searchIndex.set('dashboard', {
                title: 'Tableau de bord',
                url: '/dashboard',
                module: 'system',
                keywords: ['dashboard', 'accueil', 'statistiques']
            });
            
            this.searchIndex.set('cards', {
                title: 'Cartes consulaires',
                url: '/consular-cards',
                module: 'cards',
                keywords: ['carte', 'consulaire', 'identité']
            });
            
            this.searchIndex.set('visas', {
                title: 'Demandes de visa',
                url: '/visas',
                module: 'visas',
                keywords: ['visa', 'voyage', 'demande']
            });
            
            this.searchIndex.set('civil', {
                title: 'État civil',
                url: '/civil-status',
                module: 'civil',
                keywords: ['état', 'civil', 'naissance', 'mariage', 'décès']
            });
            
            this.searchIndex.set('legalization', {
                title: 'Légalisation',
                url: '/legalizations',
                module: 'legalization',
                keywords: ['légalisation', 'document', 'authentification']
            });
            
            this.searchIndex.set('certificates', {
                title: 'Certificats consulaires',
                url: '/consular-certificates',
                module: 'certificates',
                keywords: ['certificat', 'consulaire', 'attestation']
            });
            
            this.searchIndex.set('elections', {
                title: 'Élections consulaires',
                url: '/elections',
                module: 'elections',
                keywords: ['élection', 'vote', 'consulaire']
            });
        },

        /**
         * API publique
         */
        search(query) {
            document.getElementById('global-search-input').value = query;
            this.showSearch();
            this.performSearch(query);
        },

        openSearch() {
            this.showSearch();
        },

        closeSearch() {
            this.hideSearch();
        }
    });
}

// Styles CSS additionnels conformes à Materio
const materioSearchStyles = document.createElement('style');
materioSearchStyles.textContent = `
    .bg-purple { background-color: #6f42c1 !important; }
    .bg-orange { background-color: #fd7e14 !important; }
    .bg-indigo { background-color: #6610f2 !important; }
    .bg-pink { background-color: #e83e8c !important; }
    
    mark {
        background-color: #fff3cd;
        padding: 1px 2px;
        border-radius: 2px;
        font-weight: 500;
    }
    
    /* Animation d'entrée du modal conforme à Materio */
    .search-modal {
        animation: searchModalIn 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    @keyframes searchModalIn {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0) scale(1);
        }
    }
    
    /* Styles des badges conformes à Materio */
    .result-badge {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Amélioration des filtres */
    .filter-chip {
        font-weight: 500;
        text-transform: capitalize;
    }
    
    .filter-chip.active {
        box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
    }
    
    /* Amélioration des résultats */
    .result-item:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .result-content {
        flex: 1;
    }
    
    /* Responsive pour mobile */
    @media (max-width: 576px) {
        .search-modal {
            top: 2%;
            width: 98%;
            max-height: 96vh;
        }
        
        .search-header {
            padding: 16px;
        }
        
        .search-content {
            padding: 16px;
        }
        
        .quick-actions {
            grid-template-columns: 1fr;
        }
        
        .filter-chips {
            justify-content: center;
        }
    }
`;
document.head.appendChild(materioSearchStyles);

// Initialisation globale
window.addEventListener('DOMContentLoaded', () => {
    // API simplifiée pour les modules
    window.openSearch = () => window.sigescSearch?.openSearch();
    window.search = (query) => window.sigescSearch?.search(query);
    
    console.log('🔍 SIGESC Search Utilities loaded');
});
