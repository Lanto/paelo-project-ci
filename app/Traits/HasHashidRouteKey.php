<?php

namespace App\Traits;

use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Database\Eloquent\ModelNotFoundException;

trait HasHashidRouteKey
{
    /**
     * Encode l'ID pour les URLs (Vue -> Route)
     */
    public function getRouteKey()
    {
        return Hashids::encode($this->getKey());
    }

    /**
     * Décode l'ID pour la base de données (Route -> Controller)
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $decoded = Hashids::decode($value);
        
        if (empty($decoded)) 
        {
            throw new ModelNotFoundException();
        }

        return $this->where($field ?? $this->getKeyName(), $decoded[0])->firstOrFail();
    }
}
