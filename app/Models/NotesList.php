<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotesList extends Model
{
    protected $table = 'notes_list';
    protected $fillable = ['user_id', 'title', 'content'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}