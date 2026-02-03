<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    /**
     * index
     */
    public function index()
    {
        $data = array();

        $trainers = Trainer::where('company_id', $this->company->id)->get();
        $trainer_ids = [];
        foreach ($trainers as $trainer) {
            $trainer_ids[] = $trainer->id;
        }
        $data['trainers'] = $trainers;

        $trainer_users = User::where('company_id', $this->company->id)->whereNotIn('id', $trainer_ids)->get();
        $data['trainer_users'] = $trainer_users;

        return view('training.trainer', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $user_ids = $request->input('user_ids', []);
        $is_internal = is_array($user_ids) && count($user_ids) > 0;

        // Règles de validation selon ta logique
        $rules = [
            'training_institution' => 'required|string|max:255',
        ];

        if ($is_internal) {
            // Mode interne : user_ids fourni → fname/lname non requis (ignorés ou auto-remplis)
            $rules['user_ids'] = 'required|array|min:1';
            $rules['user_ids.*'] = 'exists:users,id';
            $rules['fname'] = 'nullable|string|max:255';
            $rules['lname'] = 'nullable|string|max:255';
        } else {
            // Mode externe : tout doit être fourni
            $rules['fname'] = 'required|string|max:255';
            $rules['lname'] = 'required|string|max:255';
            $rules['user_ids'] = 'nullable|array';
        }

        $validated = $request->validate($rules);

        $id = $request->input('id');
        $trainer = $id ? Trainer::find($id) : null;

        if ($trainer) {
            $this->check_company($trainer);
            // Mise à jour : on garde les valeurs existantes si non fournies
            $trainer->update([
                'fname' => $validated['fname'] ?? $trainer->fname,
                'lname' => $validated['lname'] ?? $trainer->lname,
                'training_institution' => $validated['training_institution'],
            ]);
        } else {
            if ($is_internal) {
                foreach ($validated['user_ids'] as $user_id) {
                    $user = User::findOrFail($user_id);
                    Trainer::create([
                        'user_id' => $user->id,
                        'fname' => $user->fname,
                        'lname' => $user->lname,
                        'training_institution' => $validated['training_institution'],
                        'company_id' => $this->company->id,
                    ]);
                }
            } else {
                Trainer::create([
                    'user_id' => 0,
                    'fname' => $validated['fname'],
                    'lname' => $validated['lname'],
                    'training_institution' => $validated['training_institution'],
                    'company_id' => $this->company->id,
                ]);
            }
        }

        return redirect()->route('trainer.list', [$locale])
            ->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $trainer = Trainer::find($id);

        if ($trainer) {
            $this->check_company($trainer);
            $trainer->delete();

            return redirect()->route('trainer.list', [$locale])->with('success', __('message.successfully_deleted'));
        } else {
            return redirect()->route('trainer.list', [$locale])->with('error', __('message.error_deleting'));
        }
    }
}
