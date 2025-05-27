<div class="tab-pane {{ $preference_for_temporary_profiles_tab }}" id="pills-preference-temporary-profiles" role="tabpanel" aria-labelledby="pills-preference-temporary-profiles-tab" tabindex="0">
    <div class="row">
        <div class="main-content container-fluid">
            <section class="section">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ __("admin.temporary_profil") }}
                        </h4>
                    </div>
                </div>
                <form action="{{ route('admin-view.store-temporary-profil', [$locale]) }}" method="POST" id="temporaryProfileForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="temporary_profil" name="temporary_profil" aria-label="{{ __('admin.go_through_2_stages_authorization_approval') }}">
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}" {{ $company->temporary_profil == $yes_or_no->id ? 'selected' : '' }}>{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                                <label for="temporary_profil">{{ __('admin.go_through_2_stages_authorization_approval') }}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="approbation_process" name="approbation_process" aria-label="{{ __('admin.directly_approved_profile') }}">
                                    @foreach ($yes_or_no_lists as $yes_or_no)
                                    <option value="{{ $yes_or_no->id }}" {{ $company->approbation_process == $yes_or_no->id ? 'selected' : '' }}>{{ __("app.$yes_or_no->name") }}</option>
                                    @endforeach
                                </select>
                                <label for="approbation_process">{{ __('admin.directly_approved_profile') }}</label>
                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="form-actions">
                        <div class="text-center">
                            <button type="submit" name="save" class="btn btn-primary">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save') }}
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Log des valeurs actuelles
        console.log('Initial temporary_profil value:', $('#temporary_profil').val());
        console.log('Initial approbation_process value:', $('#approbation_process').val());

        // Gestion du changement de temporary_profil
        $("#temporary_profil").change(function() {
            var temporary_profil = $(this).val();
            console.log('temporary_profil changed to:', temporary_profil);
            
            if (temporary_profil == "0") {
                $("#approbation_process").removeAttr("disabled");
            } else {
                $("#approbation_process").val("0");
                $("#approbation_process").attr("disabled", true);
            }
        }).change();

        // Log des données du formulaire avant soumission
        $("#temporaryProfileForm").on('submit', function(e) {
            console.log('Form submitted with values:');
            console.log('temporary_profil:', $('#temporary_profil').val());
            console.log('approbation_process:', $('#approbation_process').val());
            
            // Vérification que les champs ne sont pas désactivés
            if ($('#approbation_process').prop('disabled')) {
                $('#approbation_process').prop('disabled', false);
            }
        });
    });
</script>