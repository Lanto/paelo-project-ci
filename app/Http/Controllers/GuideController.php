<?php

namespace App\Http\Controllers;

use App\Models\Guide;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuideController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $label = $request->input('label') ?? '';

        $data = [];

        $qb_guides = Guide::select('*');
        if ($label)
        {
            $qb_guides = $qb_guides->where('label', 'like', "%$label%");
        }
        $guides = $qb_guides->get();
        $guides = $guides->filter(function ($guide) {
            $role_id = $this->user->role_user->role_id;
            $authorized_role = array_keys(@unserialize($guide->authorized_role) ?: []);
            return in_array($role_id, $authorized_role);
        });

        $data['guides'] = $guides;
        $data['label'] = $label;
        
        return view('other.guide-index', $data);
    }

    /**
     * list
     */
    public function list(Request $request)
    {
        if ($this->user->username != 'strainer1')
        {
            return redirect()->back()->with('warning', __('message.no_permission'));
        }

        $data = [];

        $label = $request->input('label') ?? '';
        $description = $request->input('description') ?? '';
        $url = $request->input('url') ?? '';
        $filename = $request->input('filename') ?? '';
        $videoname = $request->input('videoname') ?? '';
        $authorized_role = $request->input('authorized_role') ?? '';

        $qb_guides = Guide::select('*');
        $qb_guides = $label ? $qb_guides->where('label', 'like', "%$label%") : $qb_guides;
        $qb_guides = $description ? $qb_guides->where('description', 'like', "%$description%") : $qb_guides;
        $qb_guides = $url ? $qb_guides->where('url', 'like', "%$url%") : $qb_guides;
        $qb_guides = $filename ? $qb_guides->where('filename', 'like', "%$filename%") : $qb_guides;
        $qb_guides = $videoname ? $qb_guides->where('videoname', 'like', "%$videoname%") : $qb_guides;
        $qb_guides = $authorized_role ? $qb_guides->where('authorized_role', 'like', "%$authorized_role%") : $qb_guides;

        // Tri par colonne
        $sortable = ['label', 'description', 'url', 'filename', 'videoname', 'authorized_role'];
        $sort_by = $request->get('sort_by', 'label');
        $sort_order = $request->get('sort_order', 'asc');
        if (!in_array($sort_by, $sortable)) $sort_by = 'label';
        if (!in_array($sort_order, ['asc', 'desc'])) $sort_order = 'asc';
        $qb_guides = $qb_guides->orderBy($sort_by, $sort_order);

        $guides = $qb_guides->paginate($this->setting->paginate);

        $data['guides'] = $guides;
        $data['label'] = $label;
        $data['description'] = $description;
        $data['url'] = $url;
        $data['filename'] = $filename;
        $data['videoname'] = $videoname;
        $data['authorized_role'] = $authorized_role;
        $data['sort_by'] = $sort_by;
        $data['sort_order'] = $sort_order;
        
        return view('other.guide-list', $data);
    }

    /**
     * edit
     */
    public function edit(Request $request)
    {
        if ($this->user->username != 'strainer1')
        {
            return redirect()->back()->with('warning', __('message.no_permission'));
        }

        $id = $request->id;

        $data = [];
        $data['filename'] = [];
        $data['videoname'] = [];
        $data['photoname'] = [];
        
        if ($id)
        {
            $guide = Guide::find($id);  
            if (!$guide)
            {
                $this->not_found();
            }
            $data['guide'] = $guide;
            $data['filename'] = $this->unserialize($guide->filename);
            $data['videoname'] = $this->unserialize($guide->videoname);
            $data['photoname'] = $this->unserialize($guide->photoname);
        }
        $roles = Role::all();

        $data['id'] = $id;
        $data['roles'] = $roles;
        
        return view('other.guide-edit', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        if ($this->user->username != 'strainer1')
        {
            return redirect()->back()->with('warning', __('message.no_permission'));
        }

        $id = $request->input('id') ?? false;
        $label = $request->input('label') ?? false;
        $description = $request->input('description') ?? false;
        $role_ids = $request->input('role_id') ?? [];
        $url = $request->input('url') ?? false;
        $role_id = $this->user->role_user->role_id;

        // Validation de l'image : max 2MB, max 1200x800px, formats acceptés
        if ($request->hasFile('photoname'))
        {
            $request->validate([
                'photoname' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048|dimensions:max_width=1200,max_height=800',
            ], [
                'photoname.max' => __('other.image_too_large'),
                'photoname.dimensions' => __('other.image_dimensions_too_large'),
            ]);
        }
        
        // $role_ids[] = $role_id;
        $roles = Role::whereIn('id', $role_ids)->get();
        $authorized_role = [];
        foreach ($roles as $role) $authorized_role[$role->id] = $role->name;
        
        if ($id) 
        {
            $guide = Guide::find($id);
            if ($guide)
            {
                $guide->label = $label;
                $guide->description = $description;
                $guide->role_id = $role_id;
                $guide->url = $url;
                if ($request->hasFile('filename'))
                {
                    $filename = $this->unserialize($guide->filename);
                    if (count($filename))
                    {
                        $this->delete_paths($filename);
                    }
                    $filename_paths = $this->store_files($request->file('filename'), 'documents');
                    $guide->filename = serialize($filename_paths);
                }
                if ($request->hasFile('videoname'))
                {
                    $videoname = $this->unserialize($guide->videoname);
                    if (count($videoname))
                    {
                        $this->delete_paths($videoname);
                    }
                    $videoname_paths = $this->store_files($request->file('videoname'), 'videos');
                    $guide->videoname = serialize($videoname_paths);
                }
                if ($request->hasFile('photoname'))
                {
                    $photoname = $this->unserialize($guide->photoname);
                    if (count($photoname))
                    {
                        $this->delete_paths($photoname);
                    }
                    $photoname_paths = $this->store_files($request->file('photoname'), 'images');
                    $guide->photoname = serialize($photoname_paths);
                }
                $guide->authorized_role = serialize($authorized_role);
                $guide->save();
            }
            else 
            {
                $this->not_found();
            }
        }
        else 
        {
            $guide = new Guide();
            $guide->label = $label;
            $guide->description = $description;
            $guide->role_id = $role_id;
            $guide->url = $url;
            if ($request->hasFile('filename'))
            {
                $filename_paths = $this->store_files($request->file('filename'), 'documents');
                $guide->filename = serialize($filename_paths);
            }
            if ($request->hasFile('videoname'))
            {
                $videoname_paths = $this->store_files($request->file('videoname'), 'videos');
                $guide->videoname = serialize($videoname_paths);
            }
            if ($request->hasFile('photoname'))
            {
                $photoname_paths = $this->store_files($request->file('photoname'), 'images');
                $guide->photoname = serialize($photoname_paths);
            }
            $guide->authorized_role = serialize($authorized_role);
            $guide->save();
        }
        return redirect()->route('guide.list', $locale)->with('success', __('message.successfully_registered'));
    }

    /**
     * File Download
     */
    public function download_filename(Request $request)
    {
        $id = $request->id;
        if ($id) 
        {
            $guide = Guide::find($id);
            if ($guide)
            {
                $filename = $this->unserialize($guide->filename);
                foreach ($filename as $key => $val)
                {
                    if (Storage::exists($val)) 
                    {
                        return Storage::download($val, $key);
                    }
                }
            }
        }
        abort(404, __('message.file_not_found'));
    }

    /**
     * media
     */
    public function media(Request $request)
    {
        $id = $request->id;
        $name = $request->name;

        $data = [];

        if ($id)
        {
            $guide = Guide::find($id);  
            if (!$guide)
            {
                $this->not_found();
            }
            $data['guide'] = $guide;
        }
        
        $type = false;
        if ($name == 'filename')
        {
            $names = $this->unserialize($guide->filename);
            $type = 'file';
        }
        if ($name == 'videoname')
        {
            $names = $this->unserialize($guide->videoname);
            $type = 'video';
        }

        foreach ($names as $key => $val)
        {
            if (Storage::exists($val))
            {
                $data['name'] = $key;
                $data['path'] = asset(Storage::url($val));
                $extension = pathinfo(storage_path(Storage::url($val)), PATHINFO_EXTENSION);
                $data['extension'] = $extension;
            }
        }
        $data['type'] = $type;

        return view('other.guide-media', $data);
    }

    /**
     * destroy
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $guide = Guide::find($id);

        if ($guide) 
        {
            $filename = $this->unserialize($guide->filename);
            if (count($filename))
            {
                $this->delete_paths($filename);
            }
            
            $videoname = $this->unserialize($guide->videoname);
            if (count($videoname))
            {
                $this->delete_paths($videoname);
            }

            $photoname = $this->unserialize($guide->photoname);
            if (count($photoname))
            {
                $this->delete_paths($photoname);
            }

            $guide->delete();

            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->back()->with('error', __('message.error_deleting'));
        }
    }

    /**
     * delete_file
     */
    public function delete_file(Request $request)
    {
        $id = $request->id;
        $name = $request->name;
        $guide = Guide::find($id);

        if ($guide) 
        {
            $filename = $this->unserialize($guide->filename);
            if (count($filename) && $name == 'filename')
            {
                $this->delete_paths($filename);
                $guide->filename = '';
            }
            
            $videoname = $this->unserialize($guide->videoname);
            if (count($videoname) && $name == 'videoname')
            {
                $this->delete_paths($videoname);
                $guide->videoname = '';
            }

            $photoname = $this->unserialize($guide->photoname);
            if (count($photoname) && $name == 'photoname')
            {
                $this->delete_paths($photoname);
                $guide->photoname = '';
            }

            $guide->save();

            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->back()->with('error', __('message.error_deleting'));
        }
    }
}
