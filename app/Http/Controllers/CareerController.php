<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Support\Facades\Mail;
use App\Mail\CareerPosted;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::with('employer')->latest()->paginate(3);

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
            'title'  => ['required', 'min:3'],
            'salary' => ['required']
        ]);
        
        $career = Career::create([
            'title'       => request('title'),
            'salary'      => request('salary'),
            'employer_id' => 1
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
