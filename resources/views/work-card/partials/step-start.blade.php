<h2 class="my-3">Identification</h2>
<form action="#" method="POST">
    <div class="row">
        <div class="col-6">
            <div class="mb-3">
                <label for="input-date" class="form-label">Date</label>
                <input type="date" class="form-control" id="input-date" name="date" required>
            </div>
        </div>
        <div class="col-6 mt-4 d-flex align-items-center">
            <div class="ms-3 mb-3 form-check form-switch w-100">
                <input class="form-check-input" type="checkbox" role="switch" id="is-night" checked>
                <label class="form-check-label" for="input-conformite">Shift nuit ?</label>
            </div>
        </div>
   
    </div>
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="mb-3">
            <label for="input-department" class="form-label">Département</label>
            <select class="form-select" id="input-department" name="department" required>
                <option value="" selected disabled>Choisir un département</option>
                <option value="maintenance">Maintenance</option>
                <option value="production">Production</option>
                <option value="qualite">Qualité</option>
                <option value="securite">Sécurité</option>
                <option value="administration">Administration</option>
            </select>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <label for="input-subdepartment" class="form-label">Sous-département</label>
                <select class="form-select" id="input-subdepartment" name="subdepartment" required>
                    <option value="" selected disabled>Choisir un sous-département</option>
                    <option value="usine">Usine</option>
                    <option value="emballage">Emballage</option>
                    <option value="expedition">Expédition</option>
                    <option value="maintenance-electrique">Maintenance Électrique</option>
                    <option value="maintenance-mecanique">Maintenance Mécanique</option>
                    <option value="qualite-controle">Contrôle Qualité</option>
                    <option value="qualite-assurance">Assurance Qualité</option>
                </select>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <label for="input-worker-name" class="form-label">Nom du travailleur</label>
                <select class="form-select" id="input-worker-name" name="worker_name" required>
                    <option value="" selected disabled>Choisir un travailleur</option>
                    <option value="dupont_julien">Julien Dupont</option>
                    <option value="martin_sophie">Sophie Martin</option>
                    <option value="lambert_alexandre">Alexandre Lambert</option>
                    <option value="gagnon_eve">Ève Gagnon</option>
                    <option value="tremblay_luc">Luc Tremblay</option>
                </select>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <label for="input-current-user" class="form-label">Nom du supervisur</label>
                <input type="text" class="form-control" id="input-current-user" name="current_user" value="{{ Auth::user()->name }}" disabled>
            </div>
        </div>
    </div>
    <div class="row">
        <h2>Tâches à accomplir</h2>

        <div class="mb-3">
            <label for="input-situation-actuelle" class="form-label">Situation actuelle des places de travail</label>
            <input type="text" class="form-control" id="input-situation-actuelle" name="situation_actuelle" placeholder="Décrivez la situation actuelle">
        </div>
        <div class="mb-3">
            <label for="input-conditions-speciales" class="form-label">Conditions spéciales aujourd'hui</label>
            <input type="text" class="form-control" id="input-conditions-speciales" name="conditions_speciales" placeholder="Précisez les conditions spéciales">
        </div>
        <div class="mb-3">
            <label for="input-outils-materiaux" class="form-label">Outils et matériaux requis?</label>
            <select multiple class="form-select" id="input-outils-materiaux" name="outils_materiaux[]">
                <option value="tournevis">Tournevis</option>
                <option value="marteau">Marteau</option>
                <option value="cle">Clé</option>
                <option value="echelle">Échelle</option>
                <option value="perceuse">Perceuse</option>
                <option value="pince">Pince</option>
                <option value="autre">Autre</option>
            </select>
            <small class="form-text text-muted">Maintenez Ctrl (Windows) ou Cmd (Mac) pour sélectionner plusieurs options.</small>
        </div>
        <div class="mb-3">
            <label for="input-permis-particulier" class="form-label">Permis particulier requis? Si oui, lequel</label>
            <input type="text" class="form-control" id="input-permis-particulier" name="permis_particulier" placeholder="Indiquez le(s) permis requis le cas échéant">
        </div>
        <div class="mb-3">
            <label for="input-equipement-mobile" class="form-label">Équipement mobile</label>
            <select class="form-select" id="input-equipement-mobile" name="equipement_mobile">
                <option value="" selected disabled>Choisir un équipement</option>
                <option value="aucun">Aucun</option>
                <option value="chariot_elevateur">Chariot élévateur</option>
                <option value="nacelle">Nacelle</option>
                <option value="transpalette">Transpalette</option>
                <option value="autre">Autre</option>
            </select>
        </div>
        <div class="ms-3 mb-3 form-check form-switch">
            <input class="form-check-input" type="checkbox" id="input-conformite" name="conformite">
            <label class="form-check-label" for="input-conformite">Conforme</label>
        </div>
        <div class="mb-3">
            <label for="input-stationnement" class="form-label">Stationnement</label>
            <select class="form-select" id="input-stationnement" name="stationnement">
                <option value="" selected disabled>Choisir une option</option>
                <option value="interieur">Intérieur</option>
                <option value="exterieur">Extérieur</option>
                <option value="reserve">Réservé</option>
                <option value="aucun">Aucun</option>
            </select>
        </div>
    </div>
</form>