<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class PartiestModel extends Model
{
    //
    use HasFactory, Notifiable;
    protected $table = 'parties';

protected static function boot(){
        parent::boot();
        self::creating(function($model) {
        $getUser = self::orderBy('mds_id', 'desc')->first();
        if($getUser) {
            $slateID = intval(substr($getUser->mds_id, 4));
            $nextID = $slateID + 1;
        } else {
            $nextID = 1;
        }
        $model->mds_id = 'MDS-' . sprintf("%04s", $nextID);
        while(self::where('mds_id', $model->mds_id)->exists()){
            $nextID++;
            $model->mds_id = 'MDS-' . sprintf("%04s", $nextID);
        }

        });

    }
    protected $fillable = [
        'name',
        'description',
    ];

    public static function getAllParties()
    {
        return self::all();
    }
    public static function getPartyById($id)
    {
        return self::findOrFail($id);
    }
    public static function createParty($name, $description)
    {
        return self::create([
            'name' => $name,
            'description' => $description,
        ]);
    }
    public static function updateParty($id, $name, $description)
    {
        $party = self::findOrFail($id);
        $party->name = $name;
        $party->description = $description;
        $party->save();
        return $party;
    }
    public static function deleteParty($id)
    {
        $party = self::findOrFail($id);
        $party->delete();
    }
    public static function searchParties($query)
    {
        return self::where('name', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->get();
    }
    public static function exportParties()
    {
        $parties = self::all();
        $csvData = "ID,Name,Description\n";
        foreach ($parties as $party) {
            $csvData .= "{$party->id},\"{$party->name}\",\"{$party->description}\"\n";
        }
        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="parties.csv"');
    }
    public static function importParties($file)
    {
        $csvData = file_get_contents($file);
        $lines = explode("\n", $csvData);
        foreach ($lines as $line) {
            $columns = str_getcsv($line);
            if (count($columns) >= 2) {
                self::create([
                    'name' => $columns[0],
                    'description' => $columns[1],
                ]);
            }
        }
    }
    public function serialize()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
    public function serializeCompact()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }

}
