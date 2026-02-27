<div class="tab-pane fade" id="pills-document" role="tabpanel" aria-labelledby="pills-document-tab" tabindex="0">
    <div class="row">
        <div class="main-content w-100">
            <section class="section">
                <div class="card">
                    <div class="card-body">
                        <div class="container-fluid mt-12">
                            <h2 class="text-center">{{ __("app.create_external_file_training_name") }}</h2>
                            <form action="{{ route('users.ExternalTrainingFolder', ['locale' => app()->getLocale(), 'user' => $user->id]) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Champ pour le fichier -->
                                <div class="mb-3">
                                    <label for="externalTrainingFile" class="form-label">{{ __("app.external_file") }}</label>
                                    <div class="input-group">
                                        <input type="file" name="filetype" class="form-control" id="externalTrainingFile" placeholder="Select file ..." required>  
                                    </div>
                                    <small class="form-text text-muted d-block mt-2">
                                        <i class="ti ti-info-circle"></i> {{ __("app.external_training_folder_accepted_files_note") }}
                                    </small>
                                </div>

                                <!-- Champ pour la description -->
                                <div class="mb-3">
                                    <label for="description" class="form-label">{{ __("app.description") }}</label>
                                    <textarea name="description" class="form-control" id="description" rows="5"></textarea>
                                </div>

                                <!-- Champ caché pour l'ID de l'utilisateur -->
                                <input type="hidden" name="user_id" value="{{ $user->id }}">

                                <!-- Bouton de soumission -->
                                <button type="submit" class="btn btn-primary mb-3">{{ __("app.save") }}</button>
                            </form>

                            <table class="table table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __("app.description") }}</th>
                                        <th>{{ __("app.filename") }}</th>
                                        <th>{{ __("app.actions") }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($documents as $document)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $document->description ?? '—' }}</td>
                                        <td>{{ $document->filename }}</td>
                                        <td>
                                            <a href="{{ route('users.externalTrainingDocumentDownload', ['locale' => app()->getLocale(), 'document' => $document->id]) }}" class="btn btn-sm btn-outline-primary" title="{{ __("app.download") }}">
                                                <i class="ti ti-download"></i> {{ __("app.download") }}
                                            </a>
                                            <a href="{{ route('users.externalTrainingDocumentDestroy', ['locale' => app()->getLocale(), 'document' => $document->id]) }}" class="btn btn-sm btn-outline-danger ms-1" title="{{ __("app.delete") }}" onclick="return confirm('{{ __("message.training_confirm_delete_file") }}');">
                                                <i class="ti ti-trash"></i> {{ __("app.delete") }}
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4">{{ __("employer_documents.no_documents") }}</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-between">
                                <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="ti ti-arrow-left"></i> {{ __("app.back") }}</a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>