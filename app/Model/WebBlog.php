<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Scout\Searchable;

class WebBlog extends Model
{
    use Notifiable;
    use Searchable;

    protected $table = "web_blogs";


    public function searchableAs()
    {
        return 'web_blogs';
    }
}
