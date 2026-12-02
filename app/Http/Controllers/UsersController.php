<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Handlers\ImageUploadHandler;

class UsersController extends Controller
{
      public function __construct(){
        //  除了此处指定的动作以外，所有其他动作都必须登录用户才能访问
        $this->middleware('auth',['except'=>['show']]
    );
      }
     
    public function show(Request $request, User $user){
        if ($request->query('tab') === 'replies') {
            $replies = $user->replies()
                ->with('topic')
                ->recent()
                ->paginate(5)
                ->withQueryString();

            return view('users.show', compact('user', 'replies'));
        }

        $topics = $user->topics()->recent()->paginate(5);

        return view('users.show', compact('user', 'topics'));
    }
    public function edit(User $user)
    {
        $this->authorize('update', $user);
        return view('users.edit', compact('user'));
    }

     public function update(UserRequest $request, User $user,ImageUploadHandler $uploader)
    {
        $this->authorize('update', $user);
        $data = $request->validated();
        $emailChanged = strcasecmp($user->email, $data['email']) !== 0;

        if ($request->hasFile('avatar')) {
            $result = $uploader->save($request->avatar, 'avatars', $user->id);
            if ($result) {
                $data['avatar'] = $result['path'];
            }
        }

        $user->fill($data);

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();

            return redirect()
                ->route('verification.notice')
                ->with('success', '邮箱已更新，验证邮件已发送，请完成验证。');
        }

        return redirect()->route('users.show', $user->id)->with('success', '个人资料更新成功！');
    }
}
