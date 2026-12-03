<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Lga;
use App\Models\Party;
use App\Models\PollingUnit;
use App\Models\AnnouncedPuResult;

class ElectionSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to allow truncating
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing data to prevent duplicate entries if run multiple times
        // AnnouncedPuResult::truncate();
        // PollingUnit::truncate();
        // Party::truncate();
        // Lga::truncate();

        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Seed LGAs
        $lgas = [
            ['uniqueid' => 1, 'lga_id' => 1, 'lga_name' => 'Aniocha North', 'state_id' => 25],
            ['uniqueid' => 2, 'lga_id' => 2, 'lga_name' => 'Aniocha - South', 'state_id' => 25],
            ['uniqueid' => 3, 'lga_id' => 5, 'lga_name' => 'Ethiope East', 'state_id' => 25],
            ['uniqueid' => 4, 'lga_id' => 6, 'lga_name' => 'Ethiope West', 'state_id' => 25],
            ['uniqueid' => 5, 'lga_id' => 7, 'lga_name' => 'Ika North - East', 'state_id' => 25],
            ['uniqueid' => 6, 'lga_id' => 8, 'lga_name' => 'Ika - South', 'state_id' => 25],
            ['uniqueid' => 7, 'lga_id' => 9, 'lga_name' => 'Isoko North', 'state_id' => 25],
            ['uniqueid' => 8, 'lga_id' => 10, 'lga_name' => 'Isoko South', 'state_id' => 25],
            ['uniqueid' => 9, 'lga_id' => 11, 'lga_name' => 'Ndokwa East', 'state_id' => 25],
            ['uniqueid' => 10, 'lga_id' => 12, 'lga_name' => 'Ndokwa West', 'state_id' => 25],
            ['uniqueid' => 11, 'lga_id' => 13, 'lga_name' => 'Okpe', 'state_id' => 25],
            ['uniqueid' => 12, 'lga_id' => 14, 'lga_name' => 'Oshimili - North', 'state_id' => 25],
            ['uniqueid' => 13, 'lga_id' => 15, 'lga_name' => 'Oshimili - South', 'state_id' => 25],
            ['uniqueid' => 14, 'lga_id' => 16, 'lga_name' => 'Patani', 'state_id' => 25],
            ['uniqueid' => 15, 'lga_id' => 17, 'lga_name' => 'Sapele', 'state_id' => 25],
            ['uniqueid' => 16, 'lga_id' => 18, 'lga_name' => 'Udu', 'state_id' => 25],
            ['uniqueid' => 17, 'lga_id' => 19, 'lga_name' => 'Ughelli North', 'state_id' => 25],
            ['uniqueid' => 18, 'lga_id' => 20, 'lga_name' => 'Ughelli South', 'state_id' => 25],
            ['uniqueid' => 19, 'lga_id' => 21, 'lga_name' => 'Ukwuani', 'state_id' => 25],
            ['uniqueid' => 20, 'lga_id' => 22, 'lga_name' => 'Uvwie', 'state_id' => 25],
            ['uniqueid' => 21, 'lga_id' => 31, 'lga_name' => 'Bomadi', 'state_id' => 25],
            ['uniqueid' => 22, 'lga_id' => 32, 'lga_name' => 'Burutu', 'state_id' => 25],
            ['uniqueid' => 23, 'lga_id' => 33, 'lga_name' => 'Warri North', 'state_id' => 25],
            ['uniqueid' => 24, 'lga_id' => 34, 'lga_name' => 'Warri South', 'state_id' => 25],
            ['uniqueid' => 25, 'lga_id' => 35, 'lga_name' => 'Warri South West', 'state_id' => 25],
        ];
        Lga::insert($lgas);

        // 2. Seed Parties
        $parties = [
            ['id' => 1, 'partyid' => 'PDP', 'partyname' => 'PDP'],
            ['id' => 2, 'partyid' => 'DPP', 'partyname' => 'DPP'],
            ['id' => 3, 'partyid' => 'ACN', 'partyname' => 'ACN'],
            ['id' => 4, 'partyid' => 'PPA', 'partyname' => 'PPA'],
            ['id' => 5, 'partyid' => 'CDC', 'partyname' => 'CDC'],
            ['id' => 6, 'partyid' => 'JP', 'partyname' => 'JP'],
            ['id' => 7, 'partyid' => 'ANPP', 'partyname' => 'ANPP'],
            ['id' => 8, 'partyid' => 'LABOUR', 'partyname' => 'LABOUR'],
            ['id' => 9, 'partyid' => 'CPP', 'partyname' => 'CPP'],
        ];
        Party::insert($parties);

        // 3. Seed Polling Units (Only the ones with valid names to keep the dropdown clean)
        $pollingUnits = [
            ['uniqueid' => 8, 'ward_id' => 8, 'lga_id' => 17, 'polling_unit_name' => 'Sapele Ward 8 PU _', 'polling_unit_number' => 'DT1708006', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 9, 'ward_id' => 1, 'lga_id' => 19, 'polling_unit_name' => 'Primary School in Aghara', 'polling_unit_number' => 'DT1901004', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 10, 'ward_id' => 1, 'lga_id' => 19, 'polling_unit_name' => 'Ishere Primary School  Aghara', 'polling_unit_number' => 'DT1401005', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 11, 'ward_id' => 3, 'lga_id' => 34, 'polling_unit_name' => 'Igini Primary School', 'polling_unit_number' => 'DT3403005', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 12, 'ward_id' => 4, 'lga_id' => 21, 'polling_unit_name' => 'Umukwapa poll unit 1', 'polling_unit_number' => 'DT2104001', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 13, 'ward_id' => 1, 'lga_id' => 22, 'polling_unit_name' => 'Church in Effurun1 Ovie', 'polling_unit_number' => 'DT2201016', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 14, 'ward_id' => 1, 'lga_id' => 19, 'polling_unit_name' => 'Ishere Primary School Aghara', 'polling_unit_number' => 'DT1901006', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 15, 'ward_id' => 1, 'lga_id' => 22, 'polling_unit_name' => 'Effurun 2 in Uvwie', 'polling_unit_number' => 'DT2201013', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 16, 'ward_id' => 7, 'lga_id' => 7, 'polling_unit_name' => 'school in ethiope west', 'polling_unit_number' => 'DT0607005', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 17, 'ward_id' => 1, 'lga_id' => 34, 'polling_unit_name' => 'agbasa 1', 'polling_unit_number' => 'DT3401009', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 18, 'ward_id' => 1, 'lga_id' => 22, 'polling_unit_name' => 'Customary Court P.t.i Road', 'polling_unit_number' => 'DT2201007', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 19, 'ward_id' => 2, 'lga_id' => 22, 'polling_unit_name' => 'effurun 2', 'polling_unit_number' => 'DT2202011', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 20, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'asumbo town hall1', 'polling_unit_number' => 'DT3501001', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 21, 'ward_id' => 2, 'lga_id' => 22, 'polling_unit_name' => 'eki-otoi', 'polling_unit_number' => 'DT2202003', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 22, 'ward_id' => 7, 'lga_id' => 6, 'polling_unit_name' => 'pollling 3 in agbara', 'polling_unit_number' => 'DT0607003', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 23, 'ward_id' => 8, 'lga_id' => 6, 'polling_unit_name' => 'aghara ii', 'polling_unit_number' => 'DT0608006', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 24, 'ward_id' => 8, 'lga_id' => 6, 'polling_unit_name' => 'aghara ii', 'polling_unit_number' => 'Dt0608004', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 25, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'obiteogbon quarters', 'polling_unit_number' => 'DT3509006', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 26, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'okegbe quarter1', 'polling_unit_number' => 'DT3509007', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 27, 'ward_id' => 7, 'lga_id' => 6, 'polling_unit_name' => 'agbasa 1', 'polling_unit_number' => 'DT0607002', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 28, 'ward_id' => 3, 'lga_id' => 34, 'polling_unit_name' => 'gra', 'polling_unit_number' => 'DT340313', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 29, 'ward_id' => 7, 'lga_id' => 6, 'polling_unit_name' => 'agbasa 1', 'polling_unit_number' => 'DT0607014', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 30, 'ward_id' => 4, 'lga_id' => 1, 'polling_unit_name' => 'anocha north', 'polling_unit_number' => 'DT0104008', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 31, 'ward_id' => 3, 'lga_id' => 34, 'polling_unit_name' => 'gra ward', 'polling_unit_number' => 'DT340312', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 32, 'ward_id' => 7, 'lga_id' => 6, 'polling_unit_name' => 'school in ethiope west', 'polling_unit_number' => 'DT0607012', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 33, 'ward_id' => 3, 'lga_id' => 9, 'polling_unit_name' => 'ellu ', 'polling_unit_number' => 'DT0903004', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 34, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'emami quarter 2', 'polling_unit_number' => 'DT3509011', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 35, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'emami quarter 1', 'polling_unit_number' => 'DT3509010', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 36, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'oguanja quarters', 'polling_unit_number' => 'DT3509009', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 37, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'okegbe quarters 2', 'polling_unit_number' => 'DT3509008', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 38, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'obiteogbon quarters', 'polling_unit_number' => 'DT3509005', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 39, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'ajudaibo primary school', 'polling_unit_number' => 'DT3509004', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 40, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'ajudaibo primary school', 'polling_unit_number' => 'DT3509003', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 41, 'ward_id' => 4, 'lga_id' => 9, 'polling_unit_name' => 'isoko north', 'polling_unit_number' => 'DT0904003', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
            ['uniqueid' => 42, 'ward_id' => 9, 'lga_id' => 35, 'polling_unit_name' => 'hall 2', 'polling_unit_number' => 'DT3509002', 'entered_by_user' => 'Admin', 'date_entered' => now(), 'user_ip_address' => '127.0.0.1'],
        ];
        PollingUnit::insert($pollingUnits);

        // 4. Seed Announced PU Results
        // We will loop through the polling units we just created and add some dummy results for each
        $results = [];
        $partiesList = ['PDP', 'DPP', 'ACN', 'PPA', 'CDC', 'JP', 'ANPP', 'LABO', 'CPP'];

        foreach ($pollingUnits as $pu) {
            foreach ($partiesList as $party) {
                $results[] = [
                    'polling_unit_uniqueid' => $pu['uniqueid'],
                    'party_abbreviation' => $party,
                    'party_score' => rand(100, 1500), // Generate random scores for the seed
                    'entered_by_user' => 'Seeder',
                    'date_entered' => now(),
                    'user_ip_address' => '127.0.0.1',
                ];
            }
        }
        AnnouncedPuResult::insert($results);
    }
}
