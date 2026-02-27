<?php

namespace App\Http\Controllers;

use App\Models\Libro; // Importante: Importar el modelo
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Muestra la lista de libros.
     */
    public function index()
    {
        $libros = Libro::all();
        return view('libros.index', compact('libros'));
    }

    /**
     * Muestra el formulario para crear un nuevo libro.
     */
    public function create()
    {
        return view('libros.create');
    }

    /**
     * Guarda el libro en la base de datos con validaciones.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'titulo' => 'required|max:255',
        'autor'  => 'required|max:255',
        'anio'   => 'required|numeric|min:1000|max:2026',
        'resumen'=> 'nullable'
    ]);

    // Usamos validaciones
    Libro::create($validated); 

    return redirect()->route('libros.index')
                     ->with('success', '¡Libro creado exitosamente!');
}

    /**
     * Muestra un libro específico
     */
    public function show(string $id)
    {
        $libro = Libro::findOrFail($id);
        return view('libros.show', compact('libro'));
    }

    /**
     * Muestra el formulario para editar un libro existente
     */
    public function edit(string $id)
    {
        $libro = Libro::findOrFail($id);
        return view('libros.edit', compact('libro'));
    }

    /**
     * Actualiza el libro en la base de datos
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'autor'  => 'required|max:255',
            'anio'   => 'required|numeric|min:1000|max:2026',
            'resumen'=> 'nullable'
        ]);

        $libro = Libro::findOrFail($id);
        $libro->update($request->all());

        return redirect()->route('libros.index')
                         ->with('success', '¡Libro actualizado correctamente!');
    }

    /**
     * Elimina un libro de la base de datos
     */
    public function destroy(string $id)
    {
        $libro = Libro::findOrFail($id);
        $libro->delete();

        return redirect()->route('libros.index')
                         ->with('success', 'Libro eliminado con éxito.');
    }
}