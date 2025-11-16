<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        // Filters and server side pagination for initial load
        $query = Property::query();

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('title','like',"%{$s}%")
                  ->orWhere('location','like',"%{$s}%");
            });
        }

        if ($request->has('type') && $request->type != '') {
            $query->where('type',$request->type);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status',$request->status);
        }

        if ($request->has('sort_by')) {
            $sort = $request->sort_by;
            $dir = $request->get('sort_dir','desc');
            if (in_array($sort,['price','created_at'])) {
                $query->orderBy($sort,$dir);
            }
        } else {
            $query->orderBy('created_at','desc');
        }

        $properties = $query->paginate(10)->withQueryString();

        // counts
        $total = Property::count();
        $approved = Property::where('status','approved')->count();
        $pending = Property::where('status','pending')->count();
        $rejected = Property::where('status','rejected')->count();

        return view('admin.properties.index', compact('properties','total','approved','pending','rejected'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'location'=>'required|string|max:255',
            'type'=>['required', Rule::in(['pool','farmhouse','resort','airbnb','staycation'])],
            'price'=>'required|numeric',
            'description'=>'nullable|string',
            'features'=>'nullable|array',
            'images.*'=>'nullable|image|max:5120'
        ]);

        // generate unique slug
        $slug = Str::slug($request->title);
        $base = $slug;
        $i = 1;
        while (Property::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $data = $request->only(['title','location','type','price','description']);
        $data['slug'] = $slug;
        $data['features'] = $request->features ?? [];

        // images
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $name = time().'_'.uniqid().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $file->move(public_path('uploads/properties'), $name);
                $images[] = $name;
            }
        }
        $data['images'] = $images;

        $data['status'] = $request->status ?? 'pending';

        $property = Property::create($data);

        return redirect()->route('admin.properties.index')->with('success','Property created successfully');
    }

    public function show($id) {
        //
    }

    public function edit($id)
    {
        $property = Property::findOrFail($id);
        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $request->validate([
            'title'=>'required|string|max:255',
            'location'=>'required|string|max:255',
            'type'=>['required', Rule::in(['pool','farmhouse','resort','airbnb','staycation'])],
            'price'=>'required|numeric',
            'description'=>'nullable|string',
            'features'=>'nullable|array',
            'images.*'=>'nullable|image|max:5120'
        ]);

        $data = $request->only(['title','location','type','price','description']);
        $data['features'] = $request->features ?? $property->features ?? [];

        // update slug if title changed
        if ($property->title !== $request->title) {
            $slug = Str::slug($request->title);
            $base = $slug;
            $i = 1;
            while (Property::where('slug',$slug)->where('id','!=',$property->id)->exists()) {
                $slug = $base.'-'.$i++;
            }
            $data['slug'] = $slug;
        }

        // handle new images
        $images = $property->images ?? [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $name = time().'_'.uniqid().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $file->move(public_path('uploads/properties'), $name);
                $images[] = $name;
            }
        }

        // handle deleting specified old images via hidden input `delete_images[]` (send names to delete)
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $delName) {
                if (($k = array_search($delName, $images)) !== false) {
                    unset($images[$k]);
                }
                $path = public_path('uploads/properties/'.$delName);
                if (file_exists($path)) {
                    @unlink($path);
                }
            }
            // reindex
            $images = array_values($images);
        }

        $data['images'] = $images;
        $property->update($data);

        return redirect()->route('admin.properties.index')->with('success','Property updated');
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $property->delete(); // soft delete
        return redirect()->route('admin.properties.index')->with('success','Property moved to trash');
    }

    // Trash related
    public function trash(Request $request)
    {
        $trashed = Property::onlyTrashed()->paginate(10);
        return view('admin.properties.trash', compact('trashed'));
    }

    public function restore($id)
    {
        $property = Property::onlyTrashed()->findOrFail($id);
        $property->restore();
        return redirect()->route('admin.properties.trash')->with('success','Property restored');
    }

    public function forceDelete($id)
    {
        $property = Property::onlyTrashed()->findOrFail($id);
        // delete images physically
        $images = $property->images ?? [];
        foreach ($images as $img) {
            $path = public_path('uploads/properties/'.$img);
            if (file_exists($path)) {
                @unlink($path);
            }
        }
        $property->forceDelete();
        return redirect()->route('admin.properties.trash')->with('success','Property permanently deleted');
    }
}
