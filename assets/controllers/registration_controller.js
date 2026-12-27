import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'typeUtilisateur',
        'etudiantType',
        'familleFields',
        'etudiantFields',
        'paysField'
    ];

    connect() {
        this.update();
    }

    toggle() {
        this.update();
    }

    update() {
        const userType = this.typeUtilisateurTargets.find(el => el.checked)?.value;

        this.familleFieldsTarget.style.display = 'none';
        this.etudiantFieldsTarget.style.display = 'none';
        this.etudiantTypeTarget.style.display = 'none';
        this.paysFieldTarget.style.display = 'none';

        if (userType === 'famille') {
            this.familleFieldsTarget.style.display = 'block';
        }

        if (userType === 'etudiant') {
            this.etudiantFieldsTarget.style.display = 'flex';
            this.etudiantTypeTarget.style.display = 'block';

            const typeEtudiant = this.etudiantTypeTarget.querySelector('input:checked')?.value;
            if (typeEtudiant === 'international') {
                this.paysFieldTarget.style.display = 'block';
            }
        }
    }
}
