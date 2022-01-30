<?php

namespace App\Imports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;

class UsersImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        dd($row);

        return new User([
            'event_name' => $row[0],
            'event_mode' => $row[1],
            'location' => $row[2],
            'seats' => $row[3],
            'fee' => $row[4],
            'date_start' => $row[5],
            'date_end' => $row[6],
            'register_before' => $row[7],
        ]);
    }
}
