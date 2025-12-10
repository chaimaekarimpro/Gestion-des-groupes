<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GroupeController extends Controller
{
    
    static function getData(){
        return [
            'DEVOWFS206' => [
                'code' => 'YUTZ773',
                'filiere' => 'Développement digital option web full stack',
                'année' => '2024-2025'
            ],
            'DEVOAM202' => [
                'code' => '7265JEG',
                'filiere' => 'Développement digital option Application mobile',
                'année' => '2024-2025'
            ],
            'DEV104' => [
                'code' => 'OEZ8763',
                'filiere' => 'Développement digital - tronc commun',
                'année' => '2024-2025'
            ],
        ];
    }


    public function index()
    { 
        $data = self::getData();
      
        $groupes = array_keys($data);
        
        return view('form', ['groupes' => $groupes]);   
    } 


     public function valider(Request $request)
    {
        $data = self::getData();
        
        $groupeChoisi = $request->input('groupe');
        $codeSaisi = $request->input('code');
        $nomStagiaire = $request->input('nom');
        
        
        if (isset($data[$groupeChoisi]) && $data[$groupeChoisi]['code'] === $codeSaisi) {
             
            return redirect()->route('groupe', [
                'grp' => $groupeChoisi,
                'nom' => $nomStagiaire
            ]);
        } else {
             
            return redirect()->route('accueil')->with('erreur', "Accès non autorisé. Vérifiez le groupe et le code.");
        }
    }

    
    public function afficher($grp, $nom)
    {
        $data = self::getData();
        
        if (isset($data[$grp])) {
            return view('details', [
                'nom' => $nom,
                'groupe' => $grp,
                'filiere' => $data[$grp]['filiere'],
                'année' => $data[$grp]['année']
            ]);
        } else {
            return redirect()->route('accueil')->with('erreur', "Groupe introuvable.");
        }
    }
}