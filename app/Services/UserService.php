<?php
namespace App\Services;

use App\Models\User;

class UserService
{
    public function getAll()
{
    return response()->json([
        'users' => User::select('id', 'name', 'email', 'active')->get()
    ]);


}
public function update(array $data , User $user)
{
    $user->update($data);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ]);
}
}
?>
