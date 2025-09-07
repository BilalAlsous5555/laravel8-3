<?php

namespace App\Models;

use App\Models\Comment;
use App\Scops\DeletedAdminScope;
use App\Scops\LatestScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use SoftDeletes ; // 3rd way to deleting using softdeletes it is add a deleted_at field but you should add in blog_posts migration $table->dropSoftDeletes(); and $table->dropSoftDeletes();

    protected $fillable = ['title','content','user_id'];
    use HasFactory;
    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    // public function scopeLatest(Builder $query)
    // {
    //     return $query->orderBy(static::CREATED_AT ,'desc');
    // }

    public  function scopeWithMostCommented(Builder $query)
    {
        return $query->withCount('comments')->orderBy('comments_count','desc');
    }
    /// 1st way : Deleting using EVENTS ///
    public static function boot()
    {
        static::addGlobalScope(new DeletedAdminScope);// you should put it above of parent::boot() because you use softDelete
        parent::boot();
        // static::addGlobalScope(new LatestScope); // regesting the Global scope 
        
        static::deleting(function (BlogPost $post){
            $post->comments()->delete();
        });

        static::restored(function(BlogPost $post){
            $post->comments()->restore();
        });
    }
}
