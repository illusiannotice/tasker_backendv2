<?php

namespace App\Services;

use App\Models\DirectoryModel;

class fileService
{

    public function add_file(array $data, DirectoryModel $dir)
    {

        $file = $dir->files()->create($data);
        return $file;
    }
    public function del_file(array $data, DirectoryModel $dir)
    {

        $file = $dir->files()->where('name', $data['name'])->delete();
        return $file;
    }
    public function rename_file_service(array $data, DirectoryModel $dir)
    {

        $file = $dir->files()->where('name', $data['name']);
        if ($file) {
            $file->name = $data['name'];
            $file->save();
        }
    }
}
