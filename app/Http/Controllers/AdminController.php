<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AdminService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private $adminService;

    public function __construct(){
        $this->adminService = new AdminService;
    }
    public function get_users(Request $request) {
        if (!$request->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }
        return $this->adminService->get_users();
    }
    public function get_directories(Request $request, $user_id) {
        if (!$request->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }
        $user = User::find($user_id);
        return $this->adminService->get_directories($user);
    }
    public function get_files(Request $request, $name, $path, $user_id) {
        if (!$request->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }
        $dir = User::find($user_id)->directories()->where('name', $name)->where('path', $path)->first();
        return $this->adminService->get_files($dir);
    }
    public function del_user(Request $request) {
        if (!$request->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }
        $user = User::find($request->user_id);
        return $this->adminService->delete_user($user);
    }
    public function del_directory(Request $request) {  
        if (!$request->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }
        $user = User::find($request->user_id);
        $dir = $user->directories()->where('name', $request->name)->where('path', $request->path)->first();
        return $this->adminService->delete_directory($dir);
    }
    public function del_file(Request $request) {
        if (!$request->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }
        $user = User::find($request->user_id);
        $dir = $user->directories()->where('name', $request->name)->where('path', $request->path)->first();
        $file = $dir->files()->where('name', $request->file_name)->first();
        return $this->adminService->delete_file($file);
    }
}
