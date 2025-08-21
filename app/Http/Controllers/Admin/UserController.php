<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index() {
        $users = User::paginate(15);    //User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create() {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request) {
         User::create($request->validated());
         return redirect()
         ->route('users.index')
         ->with('success', 'Usuário criado com sucesso!' );
    }

    public function edit(string $id) {
       // $user = User::where('id', '=', $id)->first();
       //$user = User::where('id', $id)->firstOrFail();
       if (!$user = User::find($id)) {
        return redirect()->route('users.index')->with('message', 'O usuário não foi encontrado');
       }
       return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, string $id) {
         if (!$user = User::find($id)) {
        return back()->with('message', 'O usuário não foi encontrado');
       }
       $data = $request->only('name', 'email');
       if($request->password) {
        $data['password'] = bcrypt($request->password);
       }
       dd($data);
       $user->update($data);

       return redirect()
       ->route('users.index')
       ->with('success', 'Usuário Editado!');
    }

    public function show(string $id) {
        if (!$user = User::find($id)) {
        return back()->with('message', 'O usuário não foi encontrado');
       }
       return view('admin.users.show', compact('user'));  
    }

    public function destroy(string $id) {
        // if(Gate::denies('is-admin')) {
        //     return back()->with('success', 'Usuário sem permissão de administrador.');
        // }
        
        if (!$user = User::find($id)) {
        return back()->with('message', 'O usuário não foi encontrado');
       }
       if(Auth::user()->id === $user->id) {
            return back()->with('success', 'Você não pode deletar seu próprio usuário.');
       }

       $user->delete();

       return redirect()
       ->route('users.index')
       ->with('success', 'Usuário deletado com sucesso!');
    }
}
