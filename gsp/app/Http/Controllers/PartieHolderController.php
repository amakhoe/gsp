<?php

namespace App\Http\Controllers;

use App\Models\PartieHolderModel;
use Illuminate\Http\Request;

class PartieHolderController extends Controller
{
    public function index()
    {
        $partieHolders = PartieHolderModel::all();

        return response()->json([
            'partie_holders' => $partieHolders,
        ], 200);
    }

    public function show($id)
    {
        $partieHolder = PartieHolderModel::findOrFail($id);

        return response()->json([
            'partie_holder' => $partieHolder,
        ], 200);
    }

    public function edit($id)
    {
        $partieHolder = PartieHolderModel::findOrFail($id);

        return response()->json([
            'partie_holder' => $partieHolder,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone_no' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'parties_id' => 'required|integer',
            'account_holder' => 'nullable|string|max:255',
            'branch_address' => 'nullable|string',
            'account_nr' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'nib' => 'nullable|string|max:255',
        ]);

        $partieHolder = PartieHolderModel::create($validated);

        return response()->json([
            'message' => 'Partie holder created successfully',
            'partie_holder' => $partieHolder,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $partieHolder = PartieHolderModel::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'nullable|string|max:255',
            'phone_no' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'parties_id' => 'nullable|integer',
            'account_holder' => 'nullable|string|max:255',
            'branch_address' => 'nullable|string',
            'account_nr' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'nib' => 'nullable|string|max:255',
        ]);

        $partieHolder->fill($validated);
        $partieHolder->save();

        return response()->json([
            'message' => 'Partie holder updated successfully',
            'partie_holder' => $partieHolder,
        ], 200);
    }

    public function destroy($id)
    {
        $partieHolder = PartieHolderModel::findOrFail($id);
        $partieHolder->delete();

        return response()->json([
            'message' => 'Partie holder deleted successfully',
        ], 200);
    }
}
