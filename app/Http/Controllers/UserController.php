<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('access-permission');
        $data = User::where('role', 'kasir')->orderBy('id', 'desc')->get();
        return view('user.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = new User();

        if($request->password == $request->confirmpassword) {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->role = 'kasir';
            $user->save();
            return redirect()->route('user.index')->with('status', 'Data User Berhasil ditambahkan');
            // return response()->json('Data berhasil disimpan', 200);
        } else {
            return redirect()->route('user.index')->with('error', 'Password tidak sama');
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::find($id);
        return response()->json($user);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        
        if ($request->has('passwordEdit') && $request->passwordEdit != "") {
            if($request->passwordEdit == $request->confirmpasswordEdit) {
                
                    $user->name = $request->name;
                    $user->email = $request->email;
                    $user->password = bcrypt($request->passwordEdit);
                    $user->update();
                    return redirect()->route('user.index')->with('status', 'Data User Berhasil Diubah');
                    // return response()->json('Data berhasil disimpan', 200); 
            } else {
                return redirect()->route('user.index')->with('error', 'Password tidak sama');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::find($id)->delete();
        return redirect()->route('user.index')->with('status', 'Data User Berhasil ditambahkan');
        // return response(null, 204);
    }

    public function profil()
    {
        $profil = auth()->user();
        return view('user.profil', compact('profil'));
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();
        
        $user->name = $request->name;
        if ($request->has('password') && $request->password != "") {
            if (Hash::check($request->old_password, $user->password)) {
                if ($request->password == $request->password_confirmation) {
                    $user->password = bcrypt($request->password);
                } else {
                    return response()->json('Konfirmasi password tidak sesuai', 422);
                }
            } else {
                return response()->json('Password lama tidak sesuai', 422);
            }
        }

        // if ($request->hasFile('foto')) {
        //     $file = $request->file('foto');
        //     $nama = 'logo-' . date('YmdHis') . '.' . $file->getClientOriginalExtension();
        //     $file->move(public_path('/img'), $nama);

        //     $user->foto = "/img/$nama";
        // }

        $user->update();
        return response()->json($user, 200);
    }

    public function EditForm(Request $request)
    {
        $id=$request->get("id");
        $data=User::find($id);
        return response()->json(array(
            'status'=>'oke',
            'msg'=>view('user.EditForm',compact('data'))->render()),200);
    }
}
