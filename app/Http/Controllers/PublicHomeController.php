<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\InstitutionProfile;
use App\Models\Internship;
use App\Models\News;
use App\Models\Partner;
use App\Models\StudyProgram;
use Illuminate\Support\Carbon;

class PublicHomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $institution = InstitutionProfile::first();

        $partners = Partner::where('partnership_status', 'active')
            ->latest()
            ->take(6)
            ->get();

        $internships = Internship::with('partner')
            ->where('status', 'open')
            ->whereDate('opening_date', '<=', $today)
            ->whereDate('closing_date', '>=', $today)
            ->latest()
            ->take(3)
            ->get();

        $news = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(3)
            ->get();

        $announcements = Announcement::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(4)
            ->get();

        $studyPrograms = StudyProgram::where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        $facilities = Facility::where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        return view('public.home', compact(
            'institution',
            'partners',
            'internships',
            'news',
            'announcements',
            'studyPrograms',
            'facilities'
        ));
    }
}