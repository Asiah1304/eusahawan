<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use App\Models\State;


class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cities = array (
            'Johor' => 
            array (
              0 => 'Johor Bahru',
              1 => 'Tebrau',
              2 => 'Pasir Gudang',
              3 => 'Bukit Indah',
              4 => 'Skudai',
              5 => 'Kluang',
              6 => 'Batu Pahat',
              7 => 'Muar',
              8 => 'Ulu Tiram',
              9 => 'Senai',
              10 => 'Segamat',
              11 => 'Kulai',
              12 => 'Kota Tinggi',
              13 => 'Pontian Kechil',
              14 => 'Tangkak',
              15 => 'Bukit Bakri',
              16 => 'Yong Peng',
              17 => 'Pekan Nenas',
              18 => 'Labis',
              19 => 'Mersing',
              20 => 'Simpang Renggam',
              21 => 'Parit Raja',
              22 => 'Kelapa Sawit',
              23 => 'Buloh Kasap',
              24 => 'Chaah',
            ),
            'Kedah' => 
            array (
              0 => 'Sungai Petani',
              1 => 'Alor Setar',
              2 => 'Kulim',
              3 => 'Jitra / Kubang Pasu',
              4 => 'Baling',
              5 => 'Pendang',
              6 => 'Langkawi',
              7 => 'Yan',
              8 => 'Sik',
              9 => 'Kuala Nerang',
              10 => 'Pokok Sena',
              11 => 'Bandar Baharu',
            ),
            'Kelantan' => 
            array (
              0 => 'Kota Bharu',
              1 => 'Pangkal Kalong',
              2 => 'Tanah Merah',
              3 => 'Peringat',
              4 => 'Wakaf Baru',
              5 => 'Kadok',
              6 => 'Pasir Mas',
              7 => 'Gua Musang',
              8 => 'Kuala Krai',
              9 => 'Tumpat',
            ),
            'Melaka' => 
            array (
              0 => 'Bandaraya Melaka',
              1 => 'Bukit Baru',
              2 => 'Ayer Keroh',
              3 => 'Klebang',
              4 => 'Masjid Tanah',
              5 => 'Sungai Udang',
              6 => 'Batu Berendam',
              7 => 'Alor Gajah',
              8 => 'Bukit Rambai',
              9 => 'Ayer Molek',
              10 => 'Bemban',
              11 => 'Kuala Sungai Baru',
              12 => 'Pulau Sebang',
            ),
            'Negeri Sembilan' => 
            array (
              0 => 'Seremban',
              1 => 'Port Dickson',
              2 => 'Nilai',
              3 => 'Bahau',
              4 => 'Tampin',
              5 => 'Kuala Pilah',
            ),
            'Pahang' => 
            array (
              0 => 'Kuantan',
              1 => 'Temerloh',
              2 => 'Bentong',
              3 => 'Mentakab',
              4 => 'Raub',
              5 => 'Jerantut',
              6 => 'Pekan',
              7 => 'Kuala Lipis',
              8 => 'Bandar Jengka',
              9 => 'Bukit Tinggi',
            ),
            'Perak' => 
            array (
              0 => 'Ipoh',
              1 => 'Taiping',
              2 => 'Sitiawan',
              3 => 'Simpang Empat',
              4 => 'Teluk Intan',
              5 => 'Batu Gajah',
              6 => 'Lumut',
              7 => 'Kampung Koh',
              8 => 'Kuala Kangsar',
              9 => 'Sungai Siput Utara',
              10 => 'Tapah',
              11 => 'Bidor',
              12 => 'Parit Buntar',
              13 => 'Ayer Tawar',
              14 => 'Bagan Serai',
              15 => 'Tanjung Malim',
              16 => 'Lawan Kuda Baharu',
              17 => 'Pantai Remis',
              18 => 'Kampar',
            ),
            'Perlis' => 
            array (
              0 => 'Kangar',
              1 => 'Kuala Perlis',
            ),
            'Pulau Pinang' => 
            array (
              0 => 'Bukit Mertajam',
              1 => 'Georgetown',
              2 => 'Sungai Ara',
              3 => 'Gelugor',
              4 => 'Ayer Itam',
              5 => 'Butterworth',
              6 => 'Perai',
              7 => 'Nibong Tebal',
              8 => 'Permatang Kucing',
              9 => 'Tanjung Tokong',
              10 => 'Kepala Batas',
              11 => 'Tanjung Bungah',
              12 => 'Juru',
            ),
            'Sabah' => 
            array (
              0 => 'Kota Kinabalu',
              1 => 'Sandakan',
              2 => 'Tawau',
              3 => 'Lahad Datu',
              4 => 'Keningau',
              5 => 'Putatan',
              6 => 'Donggongon',
              7 => 'Semporna',
              8 => 'Kudat',
              9 => 'Kunak',
              10 => 'Papar',
              11 => 'Ranau',
              12 => 'Beaufort',
              13 => 'Kinarut',
              14 => 'Kota Belud',
            ),
            'Sarawak' => 
            array (
              0 => 'Kuching',
              1 => 'Miri',
              2 => 'Sibu',
              3 => 'Bintulu',
              4 => 'Limbang',
              5 => 'Sarikei',
              6 => 'Sri Aman',
              7 => 'Kapit',
              8 => 'Batu Delapan Bazaar',
              9 => 'Kota Samarahan',
            ),
            'Selangor' => 
            array (
              0 => 'Subang Jaya',
              1 => 'Klang',
              2 => 'Ampang Jaya',
              3 => 'Shah Alam',
              4 => 'Petaling Jaya',
              5 => 'Cheras',
              6 => 'Kajang',
              7 => 'Selayang Baru',
              8 => 'Rawang',
              9 => 'Taman Greenwood',
              10 => 'Semenyih',
              11 => 'Banting',
              12 => 'Balakong',
              13 => 'Gombak Setia',
              14 => 'Kuala Selangor',
              15 => 'Serendah',
              16 => 'Bukit Beruntung',
              17 => 'Pengkalan Kundang',
              18 => 'Jenjarom',
              19 => 'Sungai Besar',
              20 => 'Batu Arang',
              21 => 'Tanjung Sepat',
              22 => 'Kuang',
              23 => 'Kuala Kubu Baharu',
              24 => 'Batang Berjuntai',
              25 => 'Bandar Baru Salak Tinggi',
              26 => 'Sekinchan',
              27 => 'Sabak',
              28 => 'Tanjung Karang',
              29 => 'Beranang',
              30 => 'Sungai Pelek',
            ),
            'Terengganu' => 
            array (
              0 => 'Kuala Terengganu',
              1 => 'Chukai',
              2 => 'Dungun',
              3 => 'Kerteh',
              4 => 'Kuala Berang',
              5 => 'Marang',
              6 => 'Paka',
              7 => 'Jerteh',
            ),
            'Wilayah Persekutuan' => 
            array (
              0 => 'Kuala Lumpur',
              1 => 'Labuan',
              2 => 'Putrajaya',
            ),
          );

          foreach($cities as $key => $value){
                $state = State::firstOrCreate([
                    'name' => $key
                ]);

                foreach($value as $region){
                    Region::firstOrCreate([
                        'state_id' => $state->id,
                        'name' => $region
                    ]);
                }
          }
    }
}
