<?php 

namespace App\Services;

use App\Models\User;


class directoryService{

    public function make_dir(array $data, User $user){

        $dir = $user->directories()->create($data);
        return $dir;
    }
    public function remove_dir(array $data, User $user){
        $dir = $user->directories()->where('name', $data['name'])->where('root', $data['root'])->delete();
        return $dir;
    }
    public function rename_dir(array $data, User $user){
        
        $dir = $user->directories()->where('name', $data['name'])->where('root', $data['root']);
        if($dir){
            $dir->name = $data['new_name'];
            $dir->save(); 
        }
        return $dir;
    }
    public function move_dir(array $data, User $user){
        $dir = $user->directories()->where('name', $data['name'])->where('root', $data['root']);
        if($dir){
            $dir->root = $data['new_root'];
            $dir->save();
        }
        return $dir;
    }
}


