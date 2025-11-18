<?php 

namespace App\Services;

use App\Models\DirectoryModel;
use App\Models\User;
use App\Models\FileModel;


class AdminService
{
    public function get_users(){
        $users = User::where('is_admin', false);
        return response()->json([
            'users' => $users,
            'message' => 'Users retrieved successfully'
        ]);
    }
    public function get_directories(User $user){
        $directories = $user->directories()->get();
        return response()->json([
            'directories' => $directories,
            'message' => 'Directories retrieved successfully'
        ]);
    }
    public function get_files(DirectoryModel $dir){
        $files = $dir->files()->get();
        return response()->json([
            'files' => $files,
            'message' => 'Files retrieved successfully'
        ]);
    }
    public function delete_user(User $user){
        $user->delete();
        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }
    public function delete_directory(DirectoryModel $dir){
        $dir->delete();
        return response()->json([
            'message' => 'Directory deleted successfully'
        ]);
    }
    public function delete_file(FileModel $file){
        $file->delete();
        return response()->json([
            'message' => 'File deleted successfully'
        ]);
    }
}
