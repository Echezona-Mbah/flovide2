<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class AnnouncementController extends Controller
{
    public function active(Request $request) {

        try {

            $account = $request->user();

            if (!$account) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                    'code' => 'UNAUTHENTICATED',
                    'data' => null,
                ], 401);
            }

            // Determine audience from the authenticated model.
            if ($account instanceof Personal) {
                $audience = 'personal';
            } elseif ($account instanceof User) {
                $audience = 'business';
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported account type.',
                    'code' => 'UNSUPPORTED_ACCOUNT',
                    'data' => null,
                ], 403);
            }

            $country = strtoupper(trim((string) $account->country));

            $announcements = Announcement::query()
                ->active()
                ->forAudience($audience, $country ?: null)
                ->orderByDesc('priority')
                ->orderByDesc('published_at')
                ->get()
                ->map(function ($announcement) {
                    return [
                        'id' => $announcement->id,
                        'title' => $announcement->title,
                        'message' => $announcement->message,
                        'type' => $announcement->type,
                        'priority' => $announcement->priority,
                        'is_dismissible' => $announcement->is_dismissible,
                        'action' => $announcement->action_label
                            ? [
                                'label' => $announcement->action_label,
                                'url' => $announcement->action_url,
                            ]
                            : null,
                        'starts_at' => $announcement->starts_at,
                        'ends_at' => $announcement->ends_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Announcements retrieved successfully.',
                'data' => $announcements,
            ]);

        } catch (\Throwable $e) {
            Log::error('Failed to retrieve active announcements.', [
                'account_id' => $account->id ?? null,
                'account_type' => isset($account)
                    ? class_basename($account)
                    : null,
                'exception' => $e->getMessage(),
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve announcements.',
                'code' => 'ANNOUNCEMENT_FETCH_FAILED',
                'data' => null,
            ], 500);
        }
    }
}
