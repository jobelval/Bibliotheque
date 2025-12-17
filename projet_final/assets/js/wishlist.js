// wishlist.js - Gestion de la liste de lecture

class WishlistManager {
    constructor() {
        this.initEvents();
    }

    initEvents() {
        // Gestion de l'ajout à la wishlist
        document.addEventListener('click', (e) => {
            if (e.target.closest('.add-to-wishlist') || 
                e.target.closest('.add-to-wishlist-detail')) {
                const button = e.target.closest('button');
                const bookId = button.dataset.bookId;
                this.addToWishlist(bookId, button);
            }

            // Gestion de la suppression de la wishlist
            if (e.target.closest('.remove-from-wishlist')) {
                const item = e.target.closest('.wishlist-item');
                const bookId = item.dataset.bookId;
                this.removeFromWishlist(bookId, item);
            }
        });

        // Vider toute la wishlist
        const clearBtn = document.getElementById('clearWishlist');
        if (clearBtn) {
            clearBtn.addEventListener('click', () => this.clearWishlist());
        }

        // Exporter la wishlist
        const exportBtn = document.getElementById('exportWishlist');
        if (exportBtn) {
            exportBtn.addEventListener('click', () => this.exportWishlist());
        }
    }

    async addToWishlist(bookId, button) {
        try {
            // Animation de chargement
            const originalHtml = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;

            // Envoyer la requête au serveur
            const response = await fetch('ajax/add_to_wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ bookId: bookId })
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification('Livre ajouté à votre liste!', 'success');
                
                // Mettre à jour l'interface
                if (button.classList.contains('add-to-wishlist-detail')) {
                    button.innerHTML = '<i class="fas fa-check"></i> Dans votre liste';
                    button.classList.remove('btn-primary');
                    button.classList.add('btn-secondary');
                    button.disabled = true;
                } else {
                    button.innerHTML = '<i class="fas fa-check"></i> Ajouté';
                    setTimeout(() => {
                        button.innerHTML = originalHtml;
                        button.disabled = false;
                    }, 2000);
                }
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur lors de l\'ajout à la liste', 'error');
            button.innerHTML = originalHtml;
            button.disabled = false;
        }
    }

    async removeFromWishlist(bookId, item) {
        if (!confirm('Retirer ce livre de votre liste?')) return;

        try {
            const response = await fetch('ajax/remove_from_wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ bookId: bookId })
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification('Livre retiré de votre liste', 'success');
                
                // Animation de disparition
                item.style.opacity = '0';
                item.style.transform = 'translateX(100px)';
                setTimeout(() => {
                    item.remove();
                    this.updateWishlistCount();
                }, 300);
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur lors du retrait', 'error');
        }
    }

    async clearWishlist() {
        if (!confirm('Vider toute votre liste de lecture?')) return;

        try {
            const response = await fetch('ajax/clear_wishlist.php', {
                method: 'POST'
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification('Liste vidée', 'success');
                
                // Supprimer tous les éléments
                const items = document.querySelectorAll('.wishlist-item');
                items.forEach(item => {
                    item.style.opacity = '0';
                    item.style.transform = 'translateX(100px)';
                });
                
                setTimeout(() => {
                    document.querySelector('.wishlist-grid').innerHTML = '';
                    this.updateWishlistCount();
                }, 300);
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur lors du vidage', 'error');
        }
    }

    exportWishlist() {
        // Implémentation de l'export (PDF, CSV, etc.)
        this.showNotification('Fonctionnalité d\'export à venir!', 'info');
    }

    updateWishlistCount() {
        const countElement = document.querySelector('.wishlist-count');
        if (countElement) {
            const count = document.querySelectorAll('.wishlist-item').length;
            countElement.textContent = `${count} livre(s) dans votre liste`;
        }
    }

    showNotification(message, type = 'info') {
        // Créer une notification toast
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas fa-${this.getNotificationIcon(type)}"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(notification);

        // Animation d'entrée
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);

        // Supprimer après 3 secondes
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }

    getNotificationIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }
}

// Initialiser le gestionnaire de wishlist
document.addEventListener('DOMContentLoaded', () => {
    new WishlistManager();
});

// Styles pour les notifications
const notificationStyles = `
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 1.5rem;
    border-radius: var(--border-radius);
    background: white;
    box-shadow: var(--shadow-lg);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    transform: translateX(100%);
    opacity: 0;
    transition: all 0.3s ease;
    z-index: 1000;
    min-width: 300px;
}

.notification.show {
    transform: translateX(0);
    opacity: 1;
}

.notification-success {
    border-left: 4px solid #10b981;
    color: #065f46;
}

.notification-error {
    border-left: 4px solid #ef4444;
    color: #991b1b;
}

.notification-warning {
    border-left: 4px solid #f59e0b;
    color: #92400e;
}

.notification-info {
    border-left: 4px solid #3b82f6;
    color: #1e40af;
}

.notification i {
    font-size: 1.2rem;
}
`;

// Ajouter les styles des notifications
const styleSheet = document.createElement('style');
styleSheet.textContent = notificationStyles;
document.head.appendChild(styleSheet);