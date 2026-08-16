<?php

namespace App\Http\Controllers\WorkCard\Concerns;

use Illuminate\Database\Eloquent\Model;

trait EnsuresCurrentCompany
{
    protected function ensureCurrentCompany(Model $model): void
    {
        if ((int) $model->company_id !== (int) auth()->user()->company_id) {
            abort(404);
        }
    }
}
