<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PartiestModel;
class Partiestroller extends Controller
{
    //

    public function create_party()
    {
        return view('parties.add');
    }
    public function store_party(Request $request)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Create a new party
        $party = \App\Models\PartiestModel::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Return a success response
        return redirect('admin/meds')->with('success', 'Farmaco adicionado com sucesso');
    }
    public function show_party($id)
    {
        $party = \App\Models\PartiestModel::findOrFail($id);
        return view('parties.index', compact('party'));
    }
    public function edit_party($id)
    {
        $party['getPartyById'] = PartiestModel::getPartyById($id);
        return view('parties.edit', $party);
    }
    public function update_party(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Update the party
        $party = PartiestModel::getPartyById($id);
        $party->name = $request->name;
        $party->description = $request->description;
        $party->save();

        // Return a success response
        return redirect('admin/meds')->with('success', 'Farmaco adicionado com sucesso');
    }
    public function destroy_party($id)
  {
        $deleteRecord = MedStock::find($id);
        $deleteRecord->isDelete = 1;
        $deleteRecord->save();
    }
    public function index_parties()
    {
        $parties['getRecord'] = PartiestModel::all();
        return view('parties.index', $parties);
    }
    public function search_parties(Request $request)
    {
        $query = $request->input('query');
        $parties = \App\Models\PartiestModel::where('name', 'like', '%' . $query . '%')->get();
        return redirect('admin/meds')->with('success', 'Farmaco adicionado com sucesso');
    }
    public function export_parties()
    {
        $parties = \App\Models\PartiestModel::all();
        $csvData = "ID,Name,Description,Created At,Updated At\n";

        foreach ($parties as $party) {
            $csvData .= "{$party->id},\"{$party->name}\",\"{$party->description}\",{$party->created_at},{$party->updated_at}\n";
        }

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="parties.csv"');
    }
    public function import_parties(Request $request)
    {
        $file = $request->input('file');
        $csvData = $file->getContents();
        $lines = explode('\n', $csvData);

        foreach ($lines as $line) {
            $columns = explode(',', $line);

            if (count($columns) >= 3) {
                \App\Models\PartiestModel::create([
                    'name' => $columns[0],
                    'description' => $columns[1],
                ]);
            }
        }

        // Return a success response

        return response()->json(['message' => 'Parties imported successfully'], 200);
    }
}

