@forelse($logs as $log)
    <tr>
        <td>{{ $log->id }}</td>
        <td>{{ $log->time->format('d/m/Y H:i:s') }}</td>
        <td>{{ $log->user ? $log->user->full_name : 'N/A' }}</td>
        <td>{{ $log->getActivityTypeTextAttributed() }}</td>
        <td>{{ $log->comment ?? 'N/A' }}</td>
        <td>
            <button class="btn btn-sm btn-info" title="Voir détails">
                <i class="fas fa-eye"></i>
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center">Aucun log trouvé</td>
    </tr>
@endforelse 