<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use MongoDB\BSON\ObjectId;
use MongoDB\Laravel\Eloquent\Casts\ObjectId as CastsObjectId;

class AdvancedMongoController extends Controller
{
    /**
     * List posts with pagination, filtering, and sorting
     */
    public function index(Request $request)
    {
        $query = Post::query();

        // Filtering by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Searching by title or author
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%");
            });
        }

        // Filtering by date range (whereBetween equivalent)
        if ($request->has(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Sorting
        $sortBy = $request->get('sortBy', 'created_at');
        $order = $request->get('order', 'desc');
        $query->orderBy($sortBy, $order);

        // Pagination
        $perPage = $request->get('perPage', 10);
        $posts = $query->paginate($perPage);

        return response()->json($posts);
    }

    /**
     * Get a single post with comments (MongoDB-style join using aggregation)
     */
    public function showWithComments($id)
    {
        // Using MongoDB aggregate ($lookup)
        $post = Post::raw(function ($collection) use ($id) {
            return $collection->aggregate([
                ['$match' => ['_id' => new CastsObjectId($id)]],
                ['$lookup' => [
                    'from' => 'comments',        // assuming a 'comments' collection
                    'localField' => '_id',
                    'foreignField' => 'post_id',
                    'as' => 'comments'
                ]],
            ]);
        });

        return response()->json(iterator_to_array($post));
    }

    /**
     * Advanced update (multiple fields, conditional)
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'status' => 'required|in:published,draft,archived',
            'author' => 'nullable|string',
        ]);

        $query = Post::query();

        if ($request->has('author')) {
            $query->where('author', $request->author);
        }

        $updated = $query->update(['status' => $request->status]);

        return response()->json([
            'message' => "$updated posts updated successfully",
        ]);
    }

    /**
     * Delete posts older than a certain date
     */
    public function deleteOlder(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $deleted = Post::where('created_at', '<', $request->date)->delete();

        return response()->json([
            'message' => "$deleted old posts deleted successfully",
        ]);
    }
}