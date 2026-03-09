<div class="container">
    <table class="table table-striped table-bordered" cellpadding="1">
        <tr>    
            <td class="text-end fw-bold">{{ __('app.id') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->id }}</td>
        </tr>
        <tr>
            <td class="text-end fw-bold">{{ __('app.applicant_1st_level') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->applicant->fname }} {{ $training_demand->applicant->lname }}</td>
        </tr>
        <tr>    
            <td class="text-end fw-bold">{{ __('app.demand_date') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->demand_date }}</td>
        </tr>
        <tr>
            <td class="text-end fw-bold">{{ __('app.2nd_level_treatment') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->level2 }}</td>
        </tr>
        <tr>    
            <td class="text-end fw-bold">{{ __('app.decision_made') }}</td>
            <td class="text-start fw-normal">{{ $decision_status[$training_demand->decision_made] ?? '' }}</td>
        </tr>
        <tr>
            <td class="text-end fw-bold">{{ __('app.decision_date') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->decision_date }}</td>
        </tr>
        <tr>    
            <td class="text-end fw-bold">{{ __('app.3rd_level_treatment') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->level3 }}</td>
        </tr>
        <tr>
            <td class="text-end fw-bold">{{ __('app.final_status') }}</td>
            <td class="text-start fw-normal">{{ $decision_status[$training_demand->status] ?? '' }}</td>
        </tr>
        <tr>    
            <td class="text-end fw-bold">{{ __('app.completed_date') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->completed_date }}</td>
        </tr>
        <tr>
            <td class="text-end fw-bold">{{ __('app.user') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->user->fname }} {{ $training_demand->user->lname }}</td>
        </tr>
        <tr>    
            <td class="text-end fw-bold">{{ __('app.date_of_training') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->start_date }}</td>
        </tr>
        <tr>
            <td class="text-end fw-bold">{{ __('app.platform') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->training->platform->type }}</td>
        </tr>
        <tr>    
            <td class="text-end fw-bold">{{ __('app.training') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->training->name }}</td>
        </tr>
        <tr>
            <td class="text-end fw-bold">{{ __('app.description') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->description }}</td>
        </tr>
        <tr>    
            <td class="text-end fw-bold">{{ __('app.team') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->team->name }}</td>
        </tr>
        <tr>
            <td class="text-end fw-bold">{{ __('app.training_location') }}</td>
            <td class="text-start fw-normal">{{ $training_demand->training_location->name ?? '' }}</td>
        </tr>
    </table>
</div>