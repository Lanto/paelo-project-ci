{{-- Job Itinerary Tab Content --}}
<div class="tab-pane fade" id="pills-itinerary" role="tabpanel" aria-labelledby="pills-itinerary-tab">
    <div class="row">
        <div class="col-12">
            <h3>{{ __('app.job_itinerary_for') }}: {{ $user->fname }} {{ $user->lname }}</h3>
            
            @if($jobItineraries['assigned']->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>{{ __('app.job_itinerary_name') }}</th>
                                <th>{{ __('app.job_itinerary_description') }}</th>
                                <th>{{ __('app.category') }}</th>
                                <th>{{ __('app.training_name') }}</th>
                                <th>{{ __('app.platform') }}</th>
                                <th>{{ __('app.status') }}</th>
                                <th>{{ __('app.progression') }}</th>
                                <th>{{ __('app.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $prevJob = null;
                                $itineraries = [];
                            @endphp
                            
                            {{-- Parcours assignés --}}
                            @foreach($jobItineraries['assigned'] as $jobGroupId => $trainings)
                                @php
                                    $jobGroup = $trainings->first()->job_training_group;
                                    $itineraries[] = $jobGroupId;
                                @endphp
                                
                                @foreach($trainings as $training)
                                    @php
                                        $newJob = ($prevJob !== $jobGroup->name);
                                        $prevJob = $jobGroup->name;
                                        
                                        // Calculer la progression
                                        $progress = 0;
                                        if ($training->platform_id == 1) {
                                            // Plateforme en ligne
                                            $progress = \App\Models\UserTraining::percentageTasksCheckedBy($training->user_training_id, 'trainee');
                                            $progress = intval(100 * $progress);
                                        } else {
                                            // Plateforme présentiel
                                            $totalActivities = \App\Models\Activity::where('assigned_training_id', $training->id)->count();
                                            $completedActivities = \App\Models\Activity::where('assigned_training_id', $training->id)
                                                ->where('status', 'Completed')
                                                ->count();
                                            $progress = $totalActivities > 0 ? intval((100 * $completedActivities) / $totalActivities) : 0;
                                        }
                                        
                                        // Déterminer la couleur de fond selon le statut
                                        $bgColor = '';
                                        if ($training->status === 'Completed') {
                                            $bgColor = 'background-color: rgb(66, 245, 102)';
                                        } elseif (($training->status === 'In Progress') && $progress > 0) {
                                            $bgColor = 'background-color: rgb(230, 245, 66)';
                                        } else {
                                            $bgColor = 'background-color: rgb(245, 87, 66)';
                                        }
                                    @endphp
                                    
                                    <tr style="{{ $bgColor }}">
                                        <td>{{ $jobGroup->name }}</td>
                                        <td>{{ $jobGroup->description }}</td>
                                        <td>{{ $training->category->name ?? '' }}</td>
                                        <td>{{ $training->training->name ?? '' }}</td>
                                        <td>{{ $training->type ?? '' }}</td>
                                        <td>{{ $training->status ?? '' }}</td>
                                        <td>
                                            <label for="progress-{{ $training->id }}">{{ $progress }}%</label><br>
                                            <progress id="progress-{{ $training->id }}" value="{{ $progress }}" max="100">{{ $progress }}</progress>
                                        </td>
                                        <td>
                                            @if($newJob)
                                                <form method="POST" action="{{ route('users.remove-itinerary', ['locale' => app()->getLocale(), 'itinerary_id' => $jobGroupId, 'user_id' => $user->id]) }}" 
                                                      onsubmit="return confirm('{{ __('app.confirm_remove_itinerary') }}')" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" name="{{ $jobGroup->name }}">
                                                        {{ __('app.delete_itinerary') }}
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                            
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    {{ __('app.no_job_itineraries_found') }}
                </div>
            @endif
        </div>
    </div>
</div>