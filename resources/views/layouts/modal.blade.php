<!-- Modal dialog delete -->
<form action="#" method="post" id="modal-dialog-delete-form">
    @csrf
    @method('DELETE')
    <input id="modal-dialog-delete-id" name="id" type="hidden" value="" />
    <div id="modal-dialog-delete" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-delete-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-danger text-white">
                    <h4 class="modal-title text-white" id="modal-dialog-delete-label">
                        {{ __('message.confirmation') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div style="font-size:20px;" class="mt-0">
                        <p><span id="modal-dialog-delete-content-question">{{ __('message.confirmation_delete_item') }}</span> <span id="modal-dialog-delete-name"></span> ?</p>
                        <p class="mt-0" id="modal-dialog-delete-content"></p>
                    </div>
                </div>
                <hr />
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-danger-subtle text-danger">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.ok') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    function set_data_delete(action, id, name, content, content_question = "") {
        document.getElementById("modal-dialog-delete-form").action = action;
        document.getElementById("modal-dialog-delete-id").value = id;
        document.getElementById("modal-dialog-delete-name").innerHTML = name ? '<b>"' + name + '"</b>' : "";
        document.getElementById("modal-dialog-delete-content").innerHTML = content;
        if (content_question) {
            document.getElementById("modal-dialog-delete-content-question").innerHTML = content_question;
        }
    }
    function openDeleteModal(element) {
    // Récupérer les données depuis les attributs data-*
    var action = element.getAttribute('data-action');
    var id = element.getAttribute('data-id');
    var name = element.getAttribute('data-name');
    var message = element.getAttribute('data-message');
    var question = element.getAttribute('data-question');
    
    // Mettre à jour le formulaire
    var form = document.getElementById('modal-dialog-delete-form');
    if (form) {
        form.action = action;  // C'est la ligne cruciale !
        console.log('Formulaire action définie à:', action); // Pour debug
    }
    
    // Mettre à jour les champs cachés
    var idField = document.getElementById('modal-dialog-delete-id');
    if (idField) {
        idField.value = id;
    }
    
    // Mettre à jour les textes
    var nameElement = document.getElementById('modal-dialog-delete-name');
    if (nameElement) {
        nameElement.innerHTML = name ? '<b>"' + name + '"</b>' : "";
    }
    
    var contentElement = document.getElementById('modal-dialog-delete-content');
    if (contentElement) {
        contentElement.innerHTML = message;
    }
    
    if (question) {
        var questionElement = document.getElementById('modal-dialog-delete-content-question');
        if (questionElement) {
            questionElement.innerHTML = question;
        }
    }
}
</script>