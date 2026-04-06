<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminLeaveController extends Controller
{
    public function credit(Request $request, $userId)
    {
        $validator = Validator::make($request->all(), [
            'jours' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::findOrFail($userId);
        $user->solde_conges += $request->jours;
        $user->save();

        return response()->json([
            'message'      => 'Solde crédité avec succès',
            'user_id'      => $user->id,
            'solde_conges' => $user->solde_conges,
        ]);
    }

    public function debit(Request $request, $userId)
    {
        $validator = Validator::make($request->all(), [
            'jours' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::findOrFail($userId);

        if ($request->jours > $user->solde_conges) {
            return response()->json(['error' => 'Solde insuffisant pour ce débit'], 422);
        }

        $user->solde_conges -= $request->jours;
        $user->save();

        return response()->json([
            'message'      => 'Solde débité avec succès',
            'user_id'      => $user->id,
            'solde_conges' => $user->solde_conges,
        ]);
    }
}