<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class MongoCRUDController extends Controller
{
    //

    public function postCreate(){

        /** Using ORM */
        Post::create([
            'title' => 'First Post',
            'body' => 'Testing MongoDB with Laravel.',
            'author' => 'Admin',
            'status' => 'published'
        ]);

        /** Using Query Builder */
        // DB::connection('mongodb')->collection('posts')->insert([
        //     'title' => 'Third Post',
        //     'body' => 'Inserted with Query Builder.',
        //     'author' => 'John Doe',
        //     'status' => 'published',
        // ]);
        
        return Post::all();
    }

    public function postFind(){
        /** Using ORM */
        return Post::all();

        /** Using Query Builder */
        // return DB::connection('mongodb')->collection('posts')->get();
    }

    public function findPostById($id){
        /** Using ORM */
        return Post::find($id);

        /** Using Query Builder */
        // return DB::connection('mongodb')->collection('posts')->where('_id', new \MongoDB\BSON\ObjectId($id))->first();
    }

    public function updatePost($id){
        /** Using ORM */
        $post = Post::find($id);
        $post->title = "Updated Title";
        $post->save();
        return $post;

        /** Using Query Builder */
        // DB::connection('mongodb')->collection('posts')
        //     ->where('_id', new \MongoDB\BSON\ObjectId($id))
        //     ->update(['title' => 'Updated Title']);
        // return DB::connection('mongodb')->collection('posts')->where('_id', new \MongoDB\BSON\ObjectId($id))->first();
    }    

    public function deletePost($id){
        /** Using ORM */
        $post = Post::find($id);
        $post->delete();
        return "Post Deleted";

        /** Using Query Builder */
        // DB::connection('mongodb')->collection('posts')
        //     ->where('_id', new \MongoDB\BSON\ObjectId($id))
        //     ->delete();
        // return "Post Deleted";
    }
}
