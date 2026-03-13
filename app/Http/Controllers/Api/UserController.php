<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
      $this->userService=$userService;

    }
    public function index()
    {
        return $this->userService->getAll();
    }
    public function update(Request $request, User $user)
    {
        return $this->userService->update($request->all() , $user);
    }


    public function updateProfile(Request $request)
{
    $user = $request->user();
    $user->update($request->all());
    return response()->json([
        'message' => 'Profile updated successfully',
        'user' => $user
    ]);
}

public function uploadAvatar(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'type' => 'required|in:private,public',
        ]);

        $user = User::findOrFail(auth()->id());

        if ($request->type === 'private') {
            $user->addMedia($request->file('file'))
                 ->toMediaCollection('private', 'local');
        } else {
            $user->addMedia($request->file('file'))
                 ->toMediaCollection('public', 'public');
        }

        return response()->json(['message' => 'Uploaded']);
    }
    public function download($mediaId)
    {
        $media = Media::findOrFail($mediaId);

        abort_if($media->model_id !== auth()->id(), 403);

        return response()->download($media->getPath());
    }
}
