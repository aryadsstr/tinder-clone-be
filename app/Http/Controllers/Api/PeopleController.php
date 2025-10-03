<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\People;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/people",
     *     summary="Get people list",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number for pagination",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of people",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer"),
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="age", type="integer"),
     *             @OA\Property(property="location", type="string"),
     *             @OA\Property(
     *                 property="pictures",
     *                 type="array",
     *                 @OA\Items(type="string")
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $people = \DB::table('people')
        ->whereNotIn('id', function ($query) {
            $query->select('person_id')->from('likes');
        })
        ->paginate(10);

    	return response()->json($people);
    }

    /**
     * @OA\Post(
     *     path="/api/people/{id}/like",
     *     summary="Like or Dislike a person",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Person ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="liked_by", type="integer"),
     *             @OA\Property(property="status", type="string", enum={"like", "dislike"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success message"
     *     )
     * )
     */
    public function like(Request $request, $id)
    {
        \DB::table('likes')->insert([
            'person_id'     => $id,
            'status'        => $request->input('status', 'like'),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return response()->json(['message' => 'Action recorded']);
    }

    /**
 * @OA\Post(
 *     path="/api/people/{id}/dislike",
 *     summary="Dislike a person",
 *     tags={"People"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Person ID",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="liked_by", type="integer", example=1),
 *             @OA\Property(property="status", type="string", enum={"dislike"}, example="dislike")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Person disliked successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Disliked successfully")
 *         )
 *     )
 * )
 */
    public function dislike(Request $request, $id)
    {
        $like = Like::create([
            'person_id' => $id,
            'status'   => 'dislike',
        ]);

        return response()->json([
            'message' => 'Person disliked successfully',
            'data' => $like
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/people/liked",
     *     summary="Get list of liked people",
     *     tags={"People"},
     *     @OA\Response(
     *         response=200,
     *         description="List of liked people",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer"),
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="age", type="integer"),
     *                 @OA\Property(property="location", type="string"),
     *                 @OA\Property(
     *                     property="pictures",
     *                     type="array",
     *                     @OA\Items(type="string")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function likedPeople(Request $request)
    {

        $likedPeople = \DB::table('likes')
            ->join('people', 'likes.person_id', '=', 'people.id')
            ->where('likes.status', 'like')
            ->select('people.*')
            ->paginate(10);

        return response()->json($likedPeople);
    }

}
