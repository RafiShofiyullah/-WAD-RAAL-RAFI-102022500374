<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.tambah');
    }

    public function store(Request $request)
    {
        Menu::create([
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
            'halal'     => $request->halal,
            'alergen'   => $request->alergen,
        ]);

        return redirect('/menu');
    }

    public function destroy($id)
    {
        Menu::destroy($id);

        return redirect('/menu');
    }
}