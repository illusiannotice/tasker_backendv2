<?php

namespace App\Http\Controllers;

use App\Http\Requests\FileRequest;
use App\Services\FileService;

class FileController extends Controller
{
    private $fileServ;
    public function __construct()
    {
        $this->fileServ = new FileService;
    }
    public function get_files(FileRequest $request)
    {
        $rootDir = $request->user()->directories()->where('path', $request->path)->first();
        return $this->fileServ->get_files($request->all(), $rootDir);
    }
    public function create_file(FileRequest $request)
    {
        $rootDir = $request->user()->directories()->where('path', $request->path)->first();
        return $this->fileServ->add_file($request->all(), $rootDir);
    }
    public function delete(FileRequest $request)
    {
        $rootDir = $request->user()->directories()->where('path', $request->path)->first();
        return $this->fileServ->del_file($request->all(), $rootDir);
    }
    public function rename(FileRequest $request)
    {
        $rootDir = $request->user()->directories()->where('path', $request->path)->first();
        return $this->fileServ->rename_file_service($request->all(), $rootDir);
    }
}
