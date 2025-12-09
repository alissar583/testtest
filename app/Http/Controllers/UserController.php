<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return User::orderBy("name", "desc")->get();
    }

    public function create(Request $request)
    {
        $request->validate(
            [
                "name" => ["required", "string", "min:6", "max:32"],
                "password" => ["required", "string", "min:8", "max:32", "regex:/([A-Z])\w+/"],
                "birthday" => ["required", "date", "after:1900-01-01"],
                "avater_path" => ["nullable", "url"],
                "email" => ["required", "unique:users,email", "email"],
                "phone" => ["required", "string", function ($attr, $value, $fail) {
                    if (!str_starts_with($value, "09")) {
                        $fail("this phone number is not from syria");
                    }
                }],
            ]
        );
        return User::create([
            "name" => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'birthday' => $request->birthday,
            'avater_path' => $request->avater_path
        ]);
    }

    public function update(UserRequest $request, $id)
    {
        return User::where('id', $id)->update([
            "name" => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'birthday' => $request->birthday,
            'avater_path' => $request->avater_path
        ]);
    }

    public function delete($id)
    {
        return User::where('id', $id)->delete();
    }
}
