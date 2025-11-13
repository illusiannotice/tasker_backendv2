<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DirectoryModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent'
    ];
    public function files(){
        return $this->hasMany(FileModel::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
