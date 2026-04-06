<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LeaveController extends Controller
{
    public function solde()
    {
        $user = auth()->user();
        return response()->json([
            'solde_conges' => $user->solde_conges,
        ]);
    }

    public function request(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jours' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = auth()->user();

        if ($request->jours > $user->solde_conges) {
            return response()->json(['error' => 'Solde de congés insuffisant'], 422);
        }

        $user->solde_conges -= $request->jours;
        $user->save();

        return response()->json([
            'message'      => 'Demande de congé soumise avec succès',
            'solde_conges' => $user->solde_conges,
        ]);
    }
}