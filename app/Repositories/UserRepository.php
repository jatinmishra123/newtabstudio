<?php 
namespace App\Repositories;

use App\Models\User;
use App\Repositories\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{

public function all()
{
    return User::all();
}
public function find($id)
{
    
return User::findOrFail($id);

}
public function store(array $data){
    return User::create($data);

}
public function update($id, array $data)
{
    $user = $this->find($id);
    $user->update($data);
    return $user;
}
public function delete($id){
    return User::destroy($id);


}


}