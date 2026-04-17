<?php

namespace App\Repositories;



interface UserRepositoryInterface
{
    public function all();
    public function find($id);
    public function store(array $data);
    public function update($id,array $data);
    public function delete($id);
}
