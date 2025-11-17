<?php

namespace App\Http\Controllers;

use App\Http\Requests\DirectoryRequest;
use App\Services\DirectoryService;

/*TODO 2. finish file manager related controllers
       3. make api endpoints
*/

class DirectoryController extends Controller
{
    public function get_directories(DirectoryRequest $request)
    {
        $dirServ = new DirectoryService;
        return $dirServ->get_all_dirs($request->user(), $request->path);
    }
    public function make_directory(DirectoryRequest $request)
    {
        $dirServ = new DirectoryService;
        return $dirServ->make_dir($request->all(), $request->user());
    }
    public function remove_directory(DirectoryRequest $request) {
        $dirServ = new DirectoryService;
        return $dirServ->remove_dir($request->all(), $request->user());

    }
    public function move_directory(DirectoryRequest $request) {

        $dirServ = new DirectoryService;
        return $dirServ->move_dir($request->all(), $request->user());
    }
    public function rename_directory(DirectoryRequest $request) {

        $dirServ = new DirectoryService;
        return $dirServ->rename_dir($request->all(), $request->user());

    }
}
