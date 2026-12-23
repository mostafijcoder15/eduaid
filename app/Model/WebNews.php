<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Scout\Searchable;

class WebNews extends Model
{

    use Notifiable;
    use Searchable;

    protected $table = "web_news";


    public function searchableAs()
    {
        return 'web_news';
    }
}
