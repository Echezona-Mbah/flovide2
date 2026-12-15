<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Services\AnnouncementService;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    //
    public function __construct(
        protected AnnouncementService $announcementService
    ) {}

    //Display all announcements.
    public function index()
    {
        $announcements = Announcement::latest()->paginate(15);

        return view('admin.announcements.index', compact('announcements'));
    }

    //Show the create announcement form.
    public function create()
    {
        $submissionToken = (string) Str::uuid();
        return view('admin.announcements.create', compact('submissionToken'));
    }


    //Store a new announcement.
    public function store(StoreAnnouncementRequest $request)
    {
        $validated = $request->validated();

        $validated['is_dismissible'] = $request->boolean('is_dismissible');

        $this->announcementService->createAnnouncement($validated);

        return redirect()->route('announcements.index')->with('success', 'Announcement created successfully.');
    }

    //Show an announcement.
    public function show(Announcement $announcement)
    {
        return view('admin.announcements.show', compact('announcement'));
    }

    //Show the edit announcement form.
    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }


    //Update an announcement.
    public function update(UpdateAnnouncementRequest $request, Announcement $announcement)
    {
        $validated = $request->validated();

        $validated['is_dismissible'] = $request->boolean('is_dismissible');

        $this->announcementService->updateAnnouncement(
            $announcement->id,
            $validated
        );

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    //Publish an announcement.
    public function publish(Announcement $announcement)
    {
        $this->announcementService->publishAnnouncement(
            $announcement->id
        );

        return back()->with('success', 'Announcement published successfully.');
    }

    //Pause an announcement.
    public function pause(Announcement $announcement)
    {
        $this->announcementService->pauseAnnouncement(
            $announcement->id
        );

        return back()->with('success', 'Announcement paused successfully.');
    }

    //Archive an announcement.
    public function archive(Announcement $announcement)
    {
        $this->announcementService->archiveAnnouncement(
            $announcement->id
        );

        return back()->with('success', 'Announcement archived successfully.');
    }
}
