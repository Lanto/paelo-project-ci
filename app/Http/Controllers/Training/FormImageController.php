<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FormImageController extends Controller
{
    /**
     * List images for a form
     */
    public function index(Request $request)
    {
        $form_id = $request->form_id;
        $form = Form::with(['images' => function ($query) {
            $query->orderBy('order');
        }])->find($form_id);

        if (!$form) {
            $this->not_found();
        }

        $this->check_company($form);

        $editing_image = null;
        if ($request->image_id) {
            $editing_image = $form->images->firstWhere('id', $request->image_id);
        }

        $data = [
            'form' => $form,
            'form_images' => $form->images,
            'category' => $form->category,
            'editing_image' => $editing_image,
        ];

        return view('training.form-images', $data);
    }

    /**
     * Store or update a form image
     */
    public function store(Request $request, $locale)
    {
        $id = $request->input('id');
        $form_id = $request->input('form_id');

        $validation = [
            'form_id' => 'required|exists:forms,id',
            'image' => $id ? 'nullable|image|max:5120' : 'required|image|max:5120',
            'order' => 'nullable|integer|min:1',
            'margin_top' => 'nullable|integer',
            'margin_right' => 'nullable|integer',
            'margin_bottom' => 'nullable|integer',
            'margin_left' => 'nullable|integer',
        ];

        $request->validate($validation);

        $form = Form::find($form_id);
        if (!$form) {
            $this->not_found();
        }

        $this->check_company($form);

        $form_image = $id ? FormImage::where('form_id', $form->id)->where('id', $id)->first() : null;

        $data = [
            'form_id' => $form->id,
            'margin_top' => $request->input('margin_top', 0),
            'margin_right' => $request->input('margin_right', 0),
            'margin_bottom' => $request->input('margin_bottom', 0),
            'margin_left' => $request->input('margin_left', 0),
        ];

        $order = $request->input('order');
        if ($order) {
            $data['order'] = $order;
        } else {
            $last_order = FormImage::where('form_id', $form->id)->max('order') ?? 0;
            $data['order'] = $last_order + 1;
        }

        if ($request->hasFile('image')) {
            if ($form_image && $form_image->image_path) {
                Storage::delete($form_image->image_path);
            }
            $path = $request->file('image')->store($this->path_images . 'forms');
            $data['image_path'] = $path;
        }

        if ($form_image) {
            $form_image->update($data);
        } else {
            FormImage::create($data);
        }

        return redirect()->route('form.edit', [$locale, $form->id])->with('success', __('message.successfully_registered'));
    }

    /**
     * Delete an image
     */
    public function destroy(Request $request, $locale)
    {
        $form_id = $request->form_id;
        $id = $request->id;

        $form = Form::find($form_id);
        if (!$form) {
            $this->not_found();
        }

        $this->check_company($form);

        $form_image = FormImage::where('form_id', $form->id)->where('id', $id)->first();
        if ($form_image) {
            if ($form_image->image_path) {
                Storage::delete($form_image->image_path);
            }
            $form_image->delete();

            return redirect()->route('form.edit', [$locale, $form->id])->with('success', __('message.successfully_deleted'));
        }

        return redirect()->route('form.edit', [$locale, $form->id])->with('error', __('message.error_deleting'));
    }
}

