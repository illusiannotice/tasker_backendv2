<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FileModel;
use App\Services\fileService;

class FileController extends Controller
{
    private $fileServ;
    public function __construct()
    {
        $this->fileServ = new fileService;
    }
    public function create_file(Request $request)
    {
        $data = $request->validate();
        $rootDir = $request->user()->directories()->where('parent', $data['parent'])->where('name', $data['name']);
        return $this->fileServ->add_file($data, $rootDir);
    }
    public function delete_file(Request $request)
    {
        $data = $request->validate();
        $rootDir = $request->user()->directories()->where('parent', $data['parent'])->where('name', $data['name']);
        return $this->fileServ->del_file($data, $rootDir);
    }
    public function rename_file(Request $request)
    {
        $data = $request->validate();
        $rootDir = $request->user()->directories()->where('parent', $data['parent'])->where('name', $data['name']);
        return $this->fileServ->rename_file_service($data, $rootDir);
    }
}
