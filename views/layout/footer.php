<?php
// views/layout/footer.php
?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fonctions JavaScript utiles
        function confirmDelete(message = "Êtes-vous sûr de vouloir supprimer cet élément ?") {
            return confirm(message);
        }

        // Calcul du montant pour les locations
        function calculerMontantLocation() {
            const dateDebut = document.getElementById('date_debut');
            const dateFin = document.getElementById('date_fin');
            const vehiculeSelect = document.getElementById('vehicule_id');
            
            if (!dateDebut || !dateFin || !vehiculeSelect) return;
            
            const prixJournalier = parseFloat(vehiculeSelect.options[vehiculeSelect.selectedIndex]?.getAttribute('data-prix')) || 0;
            const montantElement = document.getElementById('montant_calcule');
            const joursElement = document.getElementById('jours_calcules');
            
            if (dateDebut.value && dateFin.value && prixJournalier > 0) {
                const debut = new Date(dateDebut.value);
                const fin = new Date(dateFin.value);
                const diffTime = Math.abs(fin - debut);
                const jours = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                const montant = jours * prixJournalier;
                
                if (joursElement) joursElement.textContent = jours + ' jours';
                if (montantElement) montantElement.textContent = montant.toFixed(2) + ' €';
            }
        }

        // Vérification de disponibilité
        function verifierDisponibilite() {
            const vehiculeId = document.getElementById('vehicule_id')?.value;
            const dateDebut = document.getElementById('date_debut')?.value;
            const dateFin = document.getElementById('date_fin')?.value;
            
            if (vehiculeId && dateDebut && dateFin) {
                // Ici vous pouvez implémenter un appel AJAX
                console.log('Vérification disponibilité:', { vehiculeId, dateDebut, dateFin });
            }
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltips Bootstrap
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Calcul automatique quand les dates changent
            ['date_debut', 'date_fin', 'vehicule_id'].forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('change', calculerMontantLocation);
                }
            });
        });
    </script>
</body>
</html>