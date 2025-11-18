<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileModel extends Model
{
    use HasFactory;
    protected $table = 'files';
    public $timestamps = false;
    protected $fillable = [
        'name'
    ];

    public function directory(){
        return $this->belongsTo(DirectoryModel::class, 'directory_id');
    }
}
