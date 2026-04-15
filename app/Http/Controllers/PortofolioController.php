<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\About;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Contact;

class PortofolioController extends Controller
{
    public function index()
    {
        $user = User::first();

        $about = About::where('user_id', $user->id)->first();

        $skills = Skill::where('user_id', $user->id)->get();

        $projects = Project::where('user_id', $user->id)
            ->latest()
            ->get();

        $experiences = Experience::where('user_id', $user->id)
            ->orderBy('start_date', 'desc')
            ->get();

        $contacts = Contact::where('user_id', $user->id)
            ->where('is_public', true)
            ->get();

        return view('portofolio.home', compact(
            'user',
            'about',
            'skills',
            'projects',
            'experiences',
            'contacts'
        ));
    }
}  
