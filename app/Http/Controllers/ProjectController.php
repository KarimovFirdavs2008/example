<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Projects;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Report\Xml\Project;

class ProjectController extends Controller
{

    public function index2(Request $request)
    {

        $query = Projects::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status_id')) {
            $query->where('status_id',$request->status_id);
        }

        if ($request->filled('tag')) {
            $query->whereJsonContains('tags',$request->tag);
        }

        if ($request->sort === 'newest'){
            $query->orderBy('created_at','desc');
        } elseif ($request->sort === 'popular'){
            $query->orderBy('id');
        }

        $projects = $query->paginate(9)->withQueryString();
        $allTags = Projects::pluck('tags')->flatten()->unique()->values();
       // dd($projects);
        return view('public.project-list', compact('projects','allTags'));

    }

    public function index()
    {
        $projects = Projects::all();
        return view('project.index', compact('projects'));
    }

    public function create(){
        return view('project.create');
    }

        public function store(Request $request){
            $data = $request->all();

            if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('project', 'public');
            }

            Projects::create($data);
            return redirect()->route('project.index')->with('success', 'Project created successfully.');

        }


            public function show(Projects $projects){
                return view('project.show', compact('projects'));
            }

                public function edit(UpdateProjectRequest $request,Projects $project){
                    return view('project.edit', compact('project'));

                    $data = $request->validate([]);


                    if ($request->hasFile('image')) {
                        $data['image'] = $request->file('image')->store('project', 'public');
                    }
                    Projects::update($data);

                    return redirect()->route('project.index')->with('success', 'Project created successfully.');

                }

                public function destroy(Projects $project){
                    $project->delete();
                    return redirect()->route('project.index')->with('success', 'Project deleted successfully.');
                }

}
