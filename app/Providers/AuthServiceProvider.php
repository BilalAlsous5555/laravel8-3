<?php

namespace App\Providers;

use App\Policies\BlogPostPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Models\Model' => 'App\Policies\ModelPolicy',
        'App\Models\Model' => 'App\Policies\BlogPostPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Gate::define('post_update',function ($user,$post){
        //     return $user->id == $post->user_id  ;
        // });

        // Gate::define('post_delete',function ($user , $post){
        //     return $user->id == $post->user_id ; 
        // });

        // / Privegeles For Admin Here This Function Overrade /All Privelges/  ///
        Gate::before(function ($user, $ability) { // before would be called before calling the two method above
            if ($user->is_Admin && in_array($ability, ['update', 'delete'])) { // to specify what the admin can overriade
                return true;
            }
        });

        /// Privegeles For Admin Here This Function Overrade /the specifec Privelges/  ///
        // Gate::before(function($user , $ability){
        //     if($user->is_Admin && in_array($ability,['update'])){
        //         return true;
        //     }
        // });

        /// Use Policy for Authorizing ///
        // Gate::define('posts.create' , BlogPostPolicy::class@create);
        //Gate::define('posts.delete' , BlogPostPolicy::class@delete);
                        //// or /////
        // Gate::resource('posts',BlogPostPolicy::class); 
    }
}
