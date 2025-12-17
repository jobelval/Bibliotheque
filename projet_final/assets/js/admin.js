// admin.js - Gestion de l'interface d'administration
document.addEventListener('DOMContentLoaded', function() {
    console.log('Admin JS loaded'); // Debug
    
    // Gestion des formulaires d'ajout
    const addBookBtn = document.getElementById('addBookBtn');
    const bookForm = document.getElementById('bookForm');
    const cancelBookBtn = document.getElementById('cancelBookBtn');
    
    const addReaderBtn = document.getElementById('addReaderBtn');
    const readerForm = document.getElementById('readerForm');
    const cancelReaderBtn = document.getElementById('cancelReaderBtn');
    
    // Toggle formulaire livre
    if (addBookBtn && bookForm) {
        console.log('Book elements found'); // Debug
        addBookBtn.addEventListener('click', function() {
            console.log('Add book clicked'); // Debug
            bookForm.style.display = bookForm.style.display === 'none' ? 'block' : 'none';
            if (readerForm) readerForm.style.display = 'none';
            
            // Scroll to form
            bookForm.scrollIntoView({ behavior: 'smooth' });
        });
        
        if (cancelBookBtn) {
            cancelBookBtn.addEventListener('click', function() {
                bookForm.style.display = 'none';
            });
        }
    } else {
        console.log('Book elements NOT found'); // Debug
    }
    
    // Toggle formulaire lecteur
    if (addReaderBtn && readerForm) {
        console.log('Reader elements found'); // Debug
        addReaderBtn.addEventListener('click', function() {
            console.log('Add reader clicked'); // Debug
            readerForm.style.display = readerForm.style.display === 'none' ? 'block' : 'none';
            if (bookForm) bookForm.style.display = 'none';
            
            // Scroll to form
            readerForm.scrollIntoView({ behavior: 'smooth' });
        });
        
        if (cancelReaderBtn) {
            cancelReaderBtn.addEventListener('click', function() {
                readerForm.style.display = 'none';
            });
        }
    } else {
        console.log('Reader elements NOT found'); // Debug
    }
    
    // Fermer les messages flash
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(flash => {
        const closeBtn = flash.querySelector('.flash-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                flash.style.opacity = '0';
                setTimeout(() => {
                    flash.remove();
                }, 300);
            });
        }
        
        // Auto-close après 5 secondes
        setTimeout(() => {
            if (flash.parentNode) {
                flash.style.opacity = '0';
                setTimeout(() => {
                    flash.remove();
                }, 300);
            }
        }, 5000);
    });
    
    // Confirmation de suppression
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
    
    // Gestion du retour des livres
    const returnButtons = document.querySelectorAll('.return-book');
    returnButtons.forEach(button => {
        button.addEventListener('click', function() {
            const loanId = this.dataset.loanId;
            if (confirm('Marquer ce livre comme retourné?')) {
                markAsReturned(loanId, this);
            }
        });
    });
    
    // Initialiser le filtrage des tableaux
    initTableFiltering();
    
    // Animation des statistiques
    animateStatistics();
});

// Filtrage des tableaux
function initTableFiltering() {
    const tables = document.querySelectorAll('.data-table');
    
    tables.forEach(table => {
        const headerRow = table.querySelector('thead tr');
        if (!headerRow) return;
        
        // Créer un champ de recherche pour chaque tableau
        const searchCell = document.createElement('th');
        searchCell.style.padding = '0.5rem';
        searchCell.style.width = '200px';
        
        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.placeholder = 'Rechercher...';
        searchInput.style.width = '100%';
        searchInput.style.padding = '0.5rem';
        searchInput.style.border = '1px solid #e5e7eb';
        searchInput.style.borderRadius = '4px';
        
        searchCell.appendChild(searchInput);
        headerRow.appendChild(searchCell);
        
        // Fonction de filtrage
        searchInput.addEventListener('input', function() {
            const searchText = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                let found = false;
                
                cells.forEach((cell, index) => {
                    // Ne pas filtrer sur la dernière colonne (actions)
                    if (index < cells.length - 1 && cell.textContent.toLowerCase().includes(searchText)) {
                        found = true;
                    }
                });
                
                row.style.display = found ? '' : 'none';
            });
        });
    });
}

// Animation des statistiques
function animateStatistics() {
    const statCards = document.querySelectorAll('.stat-card');
    
    statCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

// Marquer un livre comme retourné
function markAsReturned(loanId, button) {
    // Désactiver le bouton
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    
    // Envoyer la requête AJAX
    fetch('ajax/return_book.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ loan_id: loanId })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Supprimer la ligne du tableau
            const row = button.closest('tr');
            row.style.opacity = '0';
            setTimeout(() => {
                row.remove();
                
                // Actualiser la page si plus d'emprunts
                const remainingLoans = document.querySelectorAll('#loans tbody tr');
                if (remainingLoans.length === 0) {
                    location.reload();
                }
            }, 300);
        } else {
            alert('Erreur: ' + (data.message || 'Une erreur s\'est produite'));
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-check"></i> Retour';
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur réseau s\'est produite');
        button.disabled = false;
        button.innerHTML = '<i class="fas fa-check"></i> Retour';
    });
}

// Export des données
function exportData(type, format = 'csv') {
    const url = `export.php?type=${type}&format=${format}`;
    window.location.href = url;
}