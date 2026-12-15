<?php

namespace App\Services;

use App\Models\Announcement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AnnouncementService
{
    //Retrieve currently active announcements.
    public function getActiveAnnouncements(?string $audience = null, ?string $country = null): Collection {
        $cacheKey = 'announcements:active:'
            . ($audience ?? 'all') . ':'
            . ($country ?? 'all');

        return Cache::remember(
            $cacheKey,
            now()->addSeconds(30),
            function () use ($audience, $country) {

                $query = Announcement::query()->active();

                if ($audience !== null) {
                    $query->forAudience($audience, $country);
                }

                return $query
                    ->orderByDesc('priority')
                    ->orderByDesc('published_at')
                    ->get();
            }
        );
    }

    //Retrieve a single announcement
    public function getAnnouncementById(int $id): Announcement
    {
        return Announcement::findOrFail($id);
    }

    //Create a new announcement.
    public function createAnnouncement(array $data): Announcement
    {
        return DB::transaction(function () use ($data) {

            $admin = Auth::guard('admin')->user();

            $data['created_by'] = $admin->id;

            // $announcement = Announcement::create($data);
            $announcement = Announcement::firstOrCreate(
                ['submission_token' => $data['submission_token']], 
                $data
            );

            if ($announcement->wasRecentlyCreated) {
                $this->clearAnnouncementCache();
            }

            return $announcement;
        });
    }

    //Update an existing announcement
    public function updateAnnouncement(int $id, array $data): Announcement {

        return DB::transaction(function () use ($id, $data) {

            $announcement = Announcement::findOrFail($id);

            $admin = Auth::guard('admin')->user();

            $data['updated_by'] = $admin->id;

            $announcement->update($data);

            $this->clearAnnouncementCache();

            return $announcement->fresh();
        });
    }

    //Publish an announcement
    public function publishAnnouncement(int $id): Announcement
    {
        $announcement = Announcement::findOrFail($id);

        $admin = Auth::guard('admin')->user();

        $announcement->update([
            'status' => 'published',
            'published_at' => now(),
            'updated_by' => $admin->id,
        ]);

        $this->clearAnnouncementCache();

        return $announcement->fresh();
    }

    //Pause an announcement
    public function pauseAnnouncement(int $id): Announcement
    {
        $announcement = Announcement::findOrFail($id);
        
        $admin = Auth::guard('admin')->user();

        $announcement->update([
            'status' => 'paused',
            'updated_by' => $admin->id,
        ]);

        $this->clearAnnouncementCache();

        return $announcement->fresh();
    }

    //Archive an announcement
    public function archiveAnnouncement(int $id): Announcement
    {
        $announcement = Announcement::findOrFail($id);
        
        $admin = Auth::guard('admin')->user();

        $announcement->update([
            'status' => 'archived',
            'updated_by' => $admin->id,
        ]);

        $this->clearAnnouncementCache();

        return $announcement->fresh();
    }

    //Delete an announcement
    public function deleteAnnouncement(int $id): bool
    {
        $announcement = Announcement::findOrFail($id);

        $deleted = $announcement->delete();

        $this->clearAnnouncementCache();

        return $deleted;
    }

    //Clear cached announcement data
    public function clearAnnouncementCache(): void
    {
        $audiences = ['all', 'personal', 'business'];
        $countries = [
            'all', 'NG', 'UG', 'CA', 'KE', 'CI'
        ];

        foreach ($audiences as $audience) {
            foreach ($countries as $country) {

                Cache::forget(
                    "announcements:active:{$audience}:{$country}"
                );
            }
        }
    }
}