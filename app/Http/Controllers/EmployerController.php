<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;

class EmployerController extends Controller
{
    public function index()
    {

    $employers = Employer::all();
    return response()->json($employers);   
     
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:employers,email',
            'poste' => 'required|string',
        ]);

        $employer = Employer::create($request->all());

        return response()->json($employer, 201);
    }

    public function show($id)
    {
        $employer = Employer::find($id);
        if (!$employer) {
            return response()->json(['message' => 'Employé non trouvé'], 404);
        }

        return response()->json($employer);
    }

    public function update(Request $request, $id)
    {
        $employer = Employer::find($id);
        if (!$employer) {
            return response()->json(['message' => 'Employé non trouvé'], 404);
        }

        $request->validate([
            'nom' => 'sometimes|required|string',
            'prenom' => 'sometimes|required|string',
            'email' => 'sometimes|required|email|unique:employers,email,' . $id,
            'poste' => 'sometimes|required|string',
        ]);

        $employer->update($request->all());

        return response()->json($employer);
    }

    public function destroy($id)
    {
        $employer = Employer::find($id);
        if (!$employer) {
            return response()->json(['message' => 'Employé non trouvé'], 404);
        }

        $employer->delete();

        return response()->json(['message' => 'Employé supprimé avec succès']);
    }
}

