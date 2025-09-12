<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TeachingClass;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class TutorController extends Controller
{
    /**
     * Get filtered tutors based on search parameters (subject and mode only)
     *
     * @param Request $request
     * @return JsonResponse
     */
 public function searchTutors(Request $request): JsonResponse
{
    // Get search parameters (category and mode)
    $category = $request->get('subject'); // still use 'subject' from query param, but map to 'category'
    $mode = $request->get('mode');

    // Start building the query
    $query = User::where('role', 'teacher')
        ->whereHas('classes', function ($q) use ($category, $mode) {
            if ($category) {
                $q->where('category', 'like', '%' . $category . '%');
            }
            if ($mode) {
                $q->where('mode', $mode);
            }
        })
        ->with(['classes' => function ($q) use ($category, $mode) {
            if ($category) {
                $q->where('category', 'like', '%' . $category . '%');
            }
            if ($mode) {
                $q->where('mode', $mode);
            }
        }]);

    $tutors = $query->get();

    return response()->json([
        'success' => true,
        'data' => $tutors
    ]);
}
}