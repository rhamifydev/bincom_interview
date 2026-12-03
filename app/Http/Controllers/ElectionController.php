<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PollingUnit;
use App\Models\Lga;
use App\Models\AnnouncedPuResult;
use App\Models\Party;
use Illuminate\Support\Facades\DB;

class ElectionController extends Controller
{
    // Question 1: Display results for a specific Polling Unit
    public function showPollingUnitResult(Request $request)
{
    // Fetch only polling units that have a valid name, and eager load the LGA
    $pollingUnits = PollingUnit::with('lga')
        ->whereNotNull('polling_unit_name')
        ->where('polling_unit_name', '!=', '')
        ->orderBy('lga_id')
        ->orderBy('polling_unit_name')
        ->get();

    $results = [];
    $selectedPu = null;

    if ($request->has('polling_unit_id') && $request->polling_unit_id != '') {
        $selectedPu = PollingUnit::find($request->polling_unit_id);

        if ($selectedPu) {
            $results = AnnouncedPuResult::where('polling_unit_uniqueid', $selectedPu->uniqueid)->get();
        }
    }

    return view('question1', compact('pollingUnits', 'results', 'selectedPu'));
}

    // Question 2: Display summed total for an LGA
    public function showLgaResult(Request $request)
    {
        // Get LGAs in Delta State (State ID 25)
        $lgas = Lga::where('state_id', 25)->orderBy('lga_name')->get();

        $summedResults = [];
        $selectedLga = null;

        if ($request->has('lga_id')) {
            $selectedLga = Lga::find($request->lga_id);

            if ($selectedLga) {
                // We need to sum the results from 'announced_pu_results'
                // Joining through 'polling_unit' to filter by LGA
                $summedResults = DB::table('announced_pu_results')
                    ->join('polling_unit', 'announced_pu_results.polling_unit_uniqueid', '=', 'polling_unit.uniqueid')
                    ->where('polling_unit.lga_id', $selectedLga->lga_id)
                    ->select('announced_pu_results.party_abbreviation', DB::raw('SUM(announced_pu_results.party_score) as total_score'))
                    ->groupBy('announced_pu_results.party_abbreviation')
                    ->get();
            }
        }

        return view('question2', compact('lgas', 'summedResults', 'selectedLga'));
    }

    // Question 3: Store results for a new polling unit
    public function createNewPollingUnit()
    {
        $lgas = Lga::where('state_id', 25)->orderBy('lga_name')->get();
        $parties = Party::all();
        return view('question3', compact('lgas', 'parties'));
    }

   public function storeNewPollingUnit(Request $request)
{
    $request->validate([
        'lga_id' => 'required',
        'ward_id' => 'required',
        'polling_unit_name' => 'required|string|max:255',
        'polling_unit_number' => 'required|string|max:50',
        'party_scores' => 'required|array',
    ]);

    try {
        DB::beginTransaction();

        $pu = new PollingUnit();
        $pu->polling_unit_id = 1;
        $pu->ward_id = $request->ward_id;
        $pu->lga_id = $request->lga_id;
        $pu->polling_unit_number = $request->polling_unit_number;
        $pu->polling_unit_name = $request->polling_unit_name;
        $pu->entered_by_user = 'Admin';
        $pu->date_entered = now();
        $pu->user_ip_address = $request->ip();
        $pu->save();

        $newPuId = $pu->uniqueid;

        foreach ($request->party_scores as $partyAbbr => $score) {
            if ($score !== null && $score !== '') {
                $result = new AnnouncedPuResult();
                $result->polling_unit_uniqueid = $newPuId;
                // FIX: Truncate to 4 chars to avoid "Data too long" error
                $result->party_abbreviation = substr($partyAbbr, 0, 4);
                $result->party_score = $score;
                $result->entered_by_user = 'Admin';
                $result->date_entered = now();
                $result->user_ip_address = $request->ip();
                $result->save();
            }
        }

        DB::commit();
        return redirect()->back()->with('success', 'Polling Unit and Results saved successfully!');

    } catch (\Exception $e) {
        DB::rollback();
        return redirect()->back()->with('error', 'Error saving data: ' . $e->getMessage());
    }
}
}
