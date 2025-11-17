<?php 

namespace App\Services;

use App\Models\User;


class DirectoryService{
    public function get_all_dirs(User $user, string $path){

        return response()->json([
            'directories' => $user->directories()->where('path', $path)->get(),
            'message' => "Directories returned successfully"
        ]);

    }
    public function make_dir(array $data, User $user){

        $dir = $user->directories()->create($data);
        return response()->json(
            [
                'directory' => $dir,
                'message' => 'Directory created successfully.'
            ]);
    }
    public function remove_dir(array $data, User $user){
        $dir = $user->directories()->where('name', $data['name'])->where('root', $data['root'])->delete();
        return response()->json(
            [
                'directory' => $dir,
                'message' => 'Directory deleted successfully.'
            ]);
    }
    public function rename_dir(array $data, User $user){
        
        $dir = $user->directories()->where('name', $data['name'])->where('root', $data['root']);
        if($dir){
            $dir->name = $data['new_name'];
            $dir->save(); 
        }
        return response()->json([

            "directory" => $dir,
            "message" => "Directory renamed successfully"
        
        ]);
    }
    public function move_dir(array $data, User $user){
        $dir = $user->directories()->where('name', $data['name'])->where('root', $data['root']);
        if($dir){
            $dir->root = $data['new_root'];
            $dir->save();
        }
        return response()->json([
            'directory' => $dir,
            'message' => 'Directory moved successfully'
        ]);
    }
}


