<?php
// app/Http/Controllers/CompetencyUserController.php

namespace App\Http\Controllers\Competency_cards;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompetencyUser;
use App\Models\TrainingService;
use App\Models\User;
use App\Models\Competency; // assuming you have a Competency model
use Illuminate\Support\Facades\Storage;

class CompetencyUserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        // Récupérer les paramètres de recherche depuis la requête
        $users = User::where('company_id', $this->company->id)->get();
        $services = TrainingService::where('company_id', $this->company->id)->get();
        $competencies = Competency::where('company_id', $this->company->id)->get();
        $searchUser = $request->input('search_user');
        $searchCompetency = $request->input('search_competency');
        $searchService = $request->input('search_service');

        // Récupérer le paramètre de recherche depuis la requête
        $search = $request->input('search');

        // Construire la requête avec les filtres
        $query = CompetencyUser::with(['competency', 'service', 'user'])
            ->where('company_id', $this->company->id);

        if (auth()->user()->role_user->role_id == 6) {
            $query->whereHas('user', function($q) {
                $q->where('employer_id', auth()->user()->employer_id);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($q2) use ($search) {
                    $q2->where('fname', 'like', "%$search%")
                        ->orWhere('lname', 'like', "%$search%");
                })
                    ->orWhereHas('competency', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%$search%");
                    })
                    ->orWhereHas('service', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%$search%");
                    });
            });
        }


        // Ajouter la pagination (par exemple, 10 éléments par page)
        $competencyUsers = $query->orderBy('id', 'asc')->paginate(10);

        // Passer les données à la vue
        return view('management.competency_cards.competency_users_list', compact('competencyUsers', 'services', 'users', 'competencies'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        //$competencyUsers = CompetencyUser::all();
        $competencyUsers = CompetencyUser::with(['competency', 'service', 'user'])
            ->where('company_id', $this->company->id)
            ->get();
        $competencies = Competency::where('company_id', $this->company->id)->get();
        $services = TrainingService::where('company_id', $this->company->id)->get();
        $users = User::where('company_id', $this->company->id)->get();
        return view('management.competency_cards.competency_users', compact('competencyUsers', 'users', 'competencies', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::where('company_id', $this->company->id)->get();
        $competencies = Competency::where('company_id', $this->company->id)->get(); // assuming you have a Competency model
        $services = TrainingService::where('company_id', $this->company->id)->get();
        return view('management.competency_cards.competency_users', compact('users', 'competencies', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($locale, Request $request)
    {
        try {
            // Validation des données
            $request->validate([
                'user_id' => 'nullable',
                'competency_id' => 'required',
                'service_id' => 'required',
                'date' => 'required|date',
                'validity' => 'required',
                'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
            ]);

            // Création d'un nouvel objet CompetencyUser
            $competencyUser = new CompetencyUser();
            $competencyUser->user_id = $request->input('user_id');
            $competencyUser->competency_id = $request->input('competency_id');
            $competencyUser->service_id = $request->input('service_id');
            $competencyUser->date = $request->input('date');
            $competencyUser->validity = $request->input('validity');
            $competencyUser->company_id = auth()->user()->company_id;

            // Gestion du fichier 'coursePlan'
            if ($request->hasFile('coursePlan')) {
                $file = $request->file('coursePlan');
                $fileExtension = $file->getClientOriginalExtension();
                $filePath = '';

                if (in_array($fileExtension, ['pdf', 'docx'])) {
                    $filePath = $file->store("course-plans/{$fileExtension}s", 'public');
                } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
                    $filePath = $file->store('course-plans/images', 'public');
                }

                $competencyUser->certification = $filePath;
            }

            // Sauvegarde des données
            $competencyUser->save();

            // Réponse Ajax ou redirection
            if ($request->ajax()) {
                return response()->json($competencyUser);
            }

            return redirect()->route('competencyuser.list', $locale)->with('success', 'Service créé avec succès!');
        } catch (\Exception $e) {
            // Capture et affichage de l'erreur
            return redirect()->back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $competencyUser = CompetencyUser::find($id);
        $services = TrainingService::where('company_id', $this->company->id)->get();
        $users = User::where('company_id', $this->company->id)->get();
        $competencies = Competency::where('company_id', $this->company->id)->get(); // assuming you have a Competency model
        return view('management.competency_cards.competencyuser.edit', compact('competencyUser', 'users', 'competencies', 'services'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($locale, Request $request, $id)
    {
        try {
            // Validation des données
            $request->validate([
                'user_id' => 'nullable',
                'competency_id' => 'required',
                'service_id' => 'required',
                'date' => 'required|date',
                'validity' => 'required',
                'coursePlan' => 'nullable|mimes:pdf,docx,jpg,jpeg,png|max:2048',
            ]);

            // Récupérer l'objet CompetencyUser existant
            $competencyUser = CompetencyUser::findOrFail($id); // Trouve ou échoue si non trouvé

            // Mise à jour des champs
            $competencyUser->user_id = $request->input('user_id');
            $competencyUser->competency_id = $request->input('competency_id');
            $competencyUser->service_id = $request->input('service_id');
            $competencyUser->date = $request->input('date');
            $competencyUser->validity = $request->input('validity');
            $competencyUser->company_id = auth()->user()->company_id;

            // Gestion du fichier 'coursePlan'
            if ($request->hasFile('coursePlan')) {
                $file = $request->file('coursePlan');
                $fileExtension = $file->getClientOriginalExtension();
                $filePath = '';

                if (in_array($fileExtension, ['pdf', 'docx'])) {
                    $filePath = $file->store("course-plans/{$fileExtension}s", 'public');
                } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
                    $filePath = $file->store('course-plans/images', 'public');
                }

                // Mettre à jour le chemin du fichier de certification
                $competencyUser->certification = $filePath;
            }

            // Sauvegarde des données mises à jour
            $competencyUser->save();

            // Réponse Ajax ou redirection
            if ($request->ajax()) {
                return response()->json($competencyUser);
            }

            return redirect()->route('competencyuser.list', $locale)->with('success', 'Service mis à jour avec succès!');
        } catch (\Exception $e) {
            // Capture et affichage de l'erreur
            return redirect()->back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        // Rechercher l'enregistrement
        $competencyUser = CompetencyUser::find($id);

        // Vérifier si l'enregistrement existe
        if (!$competencyUser) {
            return redirect()->route('competencyuser.index', ['locale' => $locale])
                             ->with('error', 'L\'élément que vous essayez de supprimer n\'existe pas.');
        }

        // Supprimer l'enregistrement
        $competencyUser->delete();

        // Rediriger avec un message de succès
        return redirect()->route('competencyuser.list', ['locale' => $locale])
                         ->with('success', 'Élément supprimé avec succès.');
    }

    /**
     * Display the specified competency user details.
     */
    public function view($locale, $id)
    {
        try {
            $competencyUser = CompetencyUser::with(['user', 'competency', 'service'])
                ->where('company_id', auth()->user()->company_id)
                ->findOrFail($id);

            // Vérifier si le fichier existe
            if ($competencyUser->certification) {
                $filePath = storage_path('app/public/' . $competencyUser->certification);
                if (!file_exists($filePath)) {
                    // Si le fichier n'existe pas, on met le chemin à null
                    $competencyUser->certification = null;
                }
            }

            return view('management.users.competency-user-view', compact('competencyUser'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('users.error_loading_certification') . ': ' . $e->getMessage());
        }
    }
}
