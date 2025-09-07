<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Comment;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\CommentsTableSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
//////// The General Way In Seeding ////////
        // User Seeding 
        // $bilal = User::factory()->state([
        // 'name' => 'bilal',
        // 'email' => 'bilal@test',
        // ])->create();
        // $else = User::factory(10)->create();
        // $users = $else->concat([$bilal]);

        // Posts Seeding
        // $posts = BlogPost::factory(40)->make()->each(function($post) use($users){
        //     $post->user_id = $users->random()->id;
        //     $post->save();
        // });

        // Comments Seeding
        // $comments = Comment::factory(80)->make()->each(function ($comment) use($posts){
        //     $comment->blog_post_id = $posts->random()->id;
        //     $comment->save();
        // });
//////// End The General Way In Seeding ////////


//////// The Second Way In Seeding Using Classes////////
        if($this->command->confirm('Do you want to refresh the database?'))
        {
            $this->command->call('migrate:refresh');
            $this->command->info('Database was refreshed');
        }
        $this->call([UsersTableSeeder::class,
                    BlogPostsTableSeeder::class,
                    CommentsTableSeeder::class
                ]);
        // Note : the order is important ! 

//////// End The Second Way In Seeding Using Classes ////////
    }
}
