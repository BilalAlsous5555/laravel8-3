<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Comment;
use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostTest extends TestCase
{

    use RefreshDatabase; // to recreate the database structure by running all the migration for each testFunction

    public function testNoBlogPostsWhenNothingInDatabase()
    {
        $response = $this->get('/posts');
        $response->assertSeeText('No posts found');
    }

    public function testSee1BlogPostWhenThereIs1WithNoComments()
    {   
        $post = $this->createDummyBlogPost();
        $response = $this->get('/posts');
        $response->assertSeeText('New title');
        $response->assertSeeText('No Comments yet ! ');
        $this->assertDatabaseHas('blog_posts', [
            'title' => 'New title',
            'content' => 'Content of the blog post'
        ]);
    }

    public function testSee1BlogPostWithComments()
    {
        $post = $this->createDummyBlogPost();
        Comment::factory()->count(4)->create([
            'blog_post_id' => $post->id
        ]);
        $response = $this->get('/posts');

        $response->assertSeeText("Comments : 4");
    }

    public function testStoreValid()
    {
        $user= $this->user();
        $params = [
            'title' => 'Valid title',
            'content' => 'At least 10 characters'
        ];
        $this->actingAs($user)// for Auth
            ->post('/posts', $params)
            ->assertStatus(302)
            ->assertSessionHas('status');
        $this->assertEquals(session('status'), 'The BlogPost Was Created');
    }

    public function testStoreFail()
    {
        $user= $this->user();
        $params = [
            'title' => 'x',
            'content' => 'x'
        ];
        $this->actingAs($user)
            ->post('/posts', $params)
            ->assertStatus(302)
            ->assertSessionHas('errors');

        $messages = session('errors')->getMessages();
        $this->assertEquals($messages['title'][0], 'The title must be at least 5 characters.');
        $this->assertEquals($messages['content'][0], 'The content must be at least 5 characters.');
    }
    public function testUpdateValid()
    {
        $user= $this->user();

        $post = $this->createDummyBlogPost($user->id);

        $this->assertDatabaseHas('blog_posts', [
            'title' => 'New title',
            'content' => 'Content of the blog post'
        ]);

        $params = [
            'title' => 'A new named title',
            'content' => 'Content was Changed'
        ];
        $this->actingAs($user)
            ->put("/posts/{$post->id}", $params)
            ->assertStatus(302)
            ->assertSessionHas('status');

        $this->assertEquals(session('status'), 'BlogPost Was Updated');
        $this->assertDatabaseMissing('blog_posts',  [
            'title' => 'New title',
            'content' => 'Content of the blog post'
        ]);
    }

    public function testDelete()
    {
        $user= $this->user();
        $post = $this->createDummyBlogPost($user->id);
        $this->assertDatabaseHas('blog_posts', [
            'title' => 'New title',
            'content' => 'Content of the blog post'
        ]);
        $this->actingAs($user)
            ->delete("/posts/{$post->id}")
            ->assertStatus(302)
            ->assertSessionHas('status');
        $this->assertEquals(session('status'), 'Blog post Was Deleted!');
        // $this->assertDatabaseMissing('blog_posts',  [
        //     'title' => 'New title',
        //     'content' => 'Content of the blog post'
        // ]);
        $this->assertSoftDeleted('blog_posts',  [
            'title' => 'New title',
            'content' => 'Content of the blog post'
        ]);
    }

    private function createDummyBlogPost($userId = null): BlogPost
    {
        // $post = new BlogPost();
        // $post->title = 'New title';
        // $post->content = 'Content of the blog post';
        // $post->save();
        // return $post;
        // Add a specific record using  state method for testing
        return BlogPost::factory()->state([
            'title' => 'New title',
            'content' => 'Content of the blog post',
            'user_id' => $userId ?? $this->user()->id ,
        ])->create();
    }
}
