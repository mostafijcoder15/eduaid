<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Scout\Searchable;


class WebKnowledge extends Model
{

    use Notifiable;
    use Searchable;

    protected $table = "web_knowledges";

    protected $fillable = [
        'title', 'description',
    ];





    public function searchableAs()
    {
        return 'web_knowledge';
    }




}
