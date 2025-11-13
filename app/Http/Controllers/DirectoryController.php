<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DirectoryModel;

/*TODO 1. check middleware
       2. finish file manager related controllers
       3. make api endpoints
*/

class DirectoryController extends Controller
{
    public function make_directory(Request $request) {}
    public function remove_directory(Request $request) {}
    public function move_directory(Request $request) {}
    public function rename_directory(Request $request) {}
}
