<?php



namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function getUserConnect(Request $request)
    {

        $user = Auth::user();

        if ($user) {
            // Charger les relations et retourner les données de l'utilisateur connecté
            return response()->json($user);
        }

        // Retourner une réponse d'erreur si aucun utilisateur n'est connecté
        return response()->json(['error' => 'User not authenticated'], 401);
    }

}
