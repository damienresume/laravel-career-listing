<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Support\Facades\Mail;
use App\Mail\CareerPosted;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::with('employer')->latest()->paginate(20);

        return view('careers.index', ['careers' => $careers]);
    }

    public function create()
    {
        return view('careers.create');
    }

    public function show(Career $career)
    {
        return view('careers.show', ['career' => $career]);
    }

    public function store()
    {
        request()->validate([
            'title'            => ['required', 'min:3'],
            'salary'           => ['required'],
            'location'         => ['required'],
            'work_arrangement' => ['required'],
            'employment_type'  => ['required'],
            'job_description'  => ['required', 'min:50'],
            'qualifications'   => ['nullable'],
            'url'              => ['nullable', 'url'],
            'featured'         => ['boolean']
        ]);
        
        $career = Career::create([
            'title'            => request('title'),
            'salary'           => request('salary'),
            'location'         => request('location'),
            'work_arrangement' => request('work_arrangement'),
            'employment_type'  => request('employment_type'),
            'job_description'  => request('job_description'),
            'qualifications'   => request('qualifications'),
            'url'              => request('url'),
            'featured'         => request()->boolean('featured'),
            'employer_id'      => 1
        ]);

        Mail::to($career->employer->user)->queue(new CareerPosted($career));

        return redirect('/careers');
    }

    public function edit(Career $career)
    {
        return view('careers.edit', ['career' => $career]);
    }

    public function update(Career $career)
    {
        request()->validate([
            'title'  => ['required', 'min:3'],
            'salary' => ['required']
        ]);

        $career->update([
            'title'       => request('title'),
            'salary'      => request('salary')
        ]);

        return redirect('/careers/' . $career->id);
    }

    public function destroy(Career $career)
    {
        $career->delete();
        return redirect('/careers');
    }
}
