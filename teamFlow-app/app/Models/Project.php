<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'workspace_id',
        'name',
    ];
    public function users(){
        return $this->belongsToMany(User::class,'userProject')->withPivot('role');
    }
    public function workspace(){
        return $this->belongsTo(Workspace::class);
    }
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
