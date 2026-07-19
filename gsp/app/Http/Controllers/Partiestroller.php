<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Partiestroller extends Controller
{
    //
    public function index_parties()
    {
        return view('parties.index');
    }
    public function create_party()
    {
        return view('parties.create');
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
        return response()->json(['message' => 'Party created successfully', 'party' => $party], 201);
    }
    public function show_party($id)
    {
        $party = \App\Models\PartiestModel::findOrFail($id);
        return view('parties.show', compact('party'));
    }
    public function edit_party($id)
    {
        $party = \App\Models\PartiestModel::findOrFail($id);
        return view('parties.edit', compact('party'));
    }
    public function update_party(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Update the party
        $party = \App\Models\PartiestModel::findOrFail($id);
        $party->name = $request->name;
        $party->description = $request->description;
    $party->save();

        // Return a success response
        return response()->json(['message' => 'Party updated successfully', 'party' => $party], 200);
    }
    public function destroy_party($id)
    {
        $party = \App\Models\PartiestModel::findOrFail($id);
        $party->delete();
        $party->save();


        // Return a success response
        return response()->json(['message' => 'Party deleted successfully'], 200);
    }
    public function list_parties()
    {
        $parties = \App\Models\PartiestModel::all();
        return response()->json(['parties' => $parties], 200);
    }
    public function search_parties(Request $request)
    {
        $query = $request->input('query');
        $parties = \App\Models\PartiestModel::where('name', 'like', '%' . $query . '%')->get();
        return response()->json(['parties' => $parties], 200);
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

