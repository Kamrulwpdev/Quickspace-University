<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MainWebsiteController extends Controller
{
    // Public Front-End Landing Page Index
    public function index()
    {
        return view('welcome');
    }

    // Public University Profile / Information Desk
    public function about()
    {
        return view('frontend.about');
    }

    // Academic Program Archive Catalog List
    public function programs()
    {
        // Static collection for presentation structure matching Envato design matrix requirements
        $programs = [
            [
                'title' => 'B.Sc. in Computer Science & Engineering',
                'slug' => 'computer-science-engineering',
                'department' => 'School of Science & Engineering',
                'duration' => '4 Years (8 Semesters)',
                'description' => 'Comprehensive core architectural analysis on software engineering, algorithm arrays, and intelligent systems.'
            ],
            [
                'title' => 'Bachelor of Business Administration',
                'slug' => 'bachelor-business-administration',
                'department' => 'School of Business & Economics',
                'duration' => '4 Years (8 Semesters)',
                'description' => 'Develop managerial acumen, financial analytical skills, and enterprise strategic operational governance capabilities.'
            ]
        ];

        return view('frontend.programs', compact('programs'));
    }

    // Individual Program Spotlight Specification Routing
    public function programDetail($slug)
    {
        return view('frontend.program_detail', compact('slug'));
    }

    // Contact Communication Desks View Gateway
    public function contact()
    {
        return view('frontend.contact');
    }
}