<?php

namespace App\Http\Controllers;

use App\Models\Proyectos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ProyectosController extends Controller
{
    public function index()
    {
        $proyectos = DB::table('proyectos')->get();
    return view("projects.index", ['proyectos' => $proyectos]);
    }


    public function create()
    {
    return view("projects.index2");
    }

    public function store(Request $request)
    {
        Proyectos::create($request->all());
        return redirect('projects/')
            ->with('success', 'Proyecto creado satisfactoriamente');
    }

    public function show(Proyectos $proyecto)
    {
    }

    public function edit($id)
    {
           $proyecto = Proyectos::find($id);
           return view("projects.edit", compact('proyecto'));
    }

    public function update(Request $request, $id) 
    {
        $proyecto=Proyectos::find($id);
        $proyecto->update($request->all());
            return redirect()->route('projects.index')
                ->with('success', 'Proyecto actualizado satisfactoriamente');
    }

    public function destroy($id)
    {
            $proyecto = Proyectos::find($id);
            if (request()->isMethod('delete')) {
                $proyecto->delete();
                return redirect('projects')
                    ->with('success', 'Proyecto eliminado satisfactoriamente');
            }
            return view('projects.delete', compact('proyecto'));
    }
}