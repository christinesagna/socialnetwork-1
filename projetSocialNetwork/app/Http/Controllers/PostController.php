<?php

namespace App\Http\Controllers;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('author')->withCount(['likes','comments'])->get();

        return response()->json($posts
        );
    }
    public function poster(Request $request)
    {
          $user_id=auth()->user()->id;
          $image =$request->file('image');
          $image_path=null;
          if($image){
              $image_path='http://localhost:8000/storage/'.$image->store('post_image','public');
            }

         /*
            $post=Post::Create([
            'user_id' => $user_id,
            'content' => $request->content
            
            ]);
            */
       $post=new Post();
            $post->user_id=$user_id;
            $post->content=$request->content;
            $post->image_url=$image_path;
            $post->save();

            return response()->json([
            'message' => 'success',
            'post' => $post
        ], 201);
    }
    public function likes($post_id){
        $user_id=auth()->user()->id;
        Like::create([
            'user_id'=>$user_id,
            'post_id'=>$post_id
        ]);
        return response()->json([
            'message'=>'like reussi',
            'post_id'=>$post_id
        ],201);
    }
    public function comments(Request $request){
        $user_id=auth()->user()->id;
        $commentS=Comment::create([
            'user_id'=>$user_id,
            'post_id'=>$request->post_id,
            'content'=>$request->content
        ]);
    }
        public function getComments($post_id){
            $comments=Comment::with('user')->where('post_id',$post_id)->latest()->get();
            return response()->json($comments
            );
        }
    public function deletepost($post_id)
{
    $user_id = auth()->user()->id;

    $post = Post::where('id', $post_id)->where('user_id', $user_id)->first();
    if (!$post) {
        return response()->json([
            'message' => 'Post introuvable ou non autorisé'
        ], 404);
    }
    $post->delete();

    return response()->json([
        'message' => 'Post supprimé avec succès'
    ], 200);
}
// modif comment
public function updateComment(Request $request, $id)
{
    $user_id = auth()->user()->id;

    $comment = Comment::where('id', $id)->where('user_id', $user_id)->first();

    if (!$comment) {
        return response()->json([
            'message' => 'Commentaire introuvable ou non autorisé'
        ], 404);
    }

    $comment->content = $request->content;
    $comment->save();

    return response()->json([
        'message' => 'Commentaire modifié avec succès',
        'comment' => $comment
    ]);
}
// supprime commentaire 
public function deleteComment($id)
{
    $user_id=auth()->user()->id;
    $comment=Comment::where('id', $id)->where('user_id', $user_id)->first();

    if (!$comment) {
        return response()->json([
            'message' => 'Commentaire introuvable ou non autorisé'
        ], 404);
    }

    $comment->delete();

    return response()->json([
        'message' => 'Commentaire supprimé avec succès'
]);
}
   public function searchPosts(Request $request)
{
     $search = $request->query('q');
     $results = DB::select("SELECT p.*,u.id as user_id,u.name as author_name,u.email as author_email
     FROM posts p
     INNER JOIN users u ON p.user_id = u.id
     WHERE p.content LIKE '%".$search."%' OR u.name LIKE '%".$search."%'");

    $formattedPosts = [];
    foreach ($results as $row) {
        $formattedPosts[] = [
        'id' => $row->id,
        'content' => $row->content,
        'created_at'=> $row->created_at,
        'updated_at'=> $row->updated_at,
        'author' => [
            'id'=> $row->user_id,
            'name' => $row->author_name,
            'email'=> $row->author_email
        ]
        ];
    }
    return response()->json(['posts' => $formattedPosts]);
}
}