<?php

namespace App\Services;

use App\Models\DirectoryModel;
use PhpParser\Node\Stmt\TryCatch;

class FileService
{
    public function get_files(array $data, DirectoryModel $dir){
        try{
            $files = $dir->files()->get();
            return response()->json([
                'files' => $files,
                'message' => 'Files retrieved successfully'
            ]);
        }catch(\Exception $e){
            return response()->json([
                'message' => 'Failed to retrieve files'
            ], 409);
        }
    }
    public function add_file(array $data, DirectoryModel $dir)
    {

        $file = $dir->files()->create($data);
        return response()->json([
                'file' => $file,
                'message' => 'Files retrieved successfully'
            ]);
    }
    public function del_file(array $data, DirectoryModel $dir)
    {

        $file = $dir->files()->where('name', $data['name'])->delete();
        return response()->json([
                'file' => $file,
                'message' => 'Files retrieved successfully'
            ]);;
    }
    public function rename_file_service(array $data, DirectoryModel $dir)
    {

        $file = $dir->files()->where('name', $data['name']);
        if ($file) {
            $file->name = $data['name'];
            $file->save();
        }
        return response()->json([
                'file' => $file,
                'message' => 'Files retrieved successfully'
            ]);
    }
}
