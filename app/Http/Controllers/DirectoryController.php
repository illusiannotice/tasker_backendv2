<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DirectoryModel;
use App\Services\directoryService;

/*TODO 2. finish file manager related controllers
       3. make api endpoints
*/

class DirectoryController extends Controller
{
    public function get_directories(Request $request)
    {

        $dirServ = new directoryService;
        return $dirServ($request->user());
    }
    public function make_directory(Request $request)
    {

        $data = $request->validate();
        $dirServ = new directoryService;
        return $dirServ->make_dir($data, $request->user());
    }
    public function remove_directory(Request $request) {

        $data = $request->validate();
        $dirServ = new directoryService;
        return $dirServ->remove_dir($data, $request->user());

    }
    public function move_directory(Request $request) {

        $data = $request->validate();
        $dirServ = new directoryService;
        return $dirServ->move_dir($data, $request->user());
    }
    public function rename_directory(Request $request) {

        $data = $request->validate();
        $dirServ = new directoryService;
        return $dirServ->rename_dir($data, $request->user());

    }
}
