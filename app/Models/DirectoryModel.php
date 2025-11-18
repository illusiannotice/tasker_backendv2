<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DirectoryModel extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'directories';
    protected $fillable = [
        'name',
        'path'
    ];
    public function files(){
        return $this->hasMany(FileModel::class, 'directory_id');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
