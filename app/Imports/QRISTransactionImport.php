<?php

namespace App\Imports;

use App\Models\QrisTransaction;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QRISTransactionImport implements ToModel, WithHeadingRow
{
    private $totalRows = 0;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        ++$this->totalRows;

        $trxTime = Carbon::createFromFormat('d/m/Y - H:i:s', $row["trx_time"]);

        $dataInsertOrUpdate = [
            'trx_time'      => $trxTime,
            'trx_id'        => $row["trx_id"],
            'merchant_name' => $row["merchant_name"],
            'terminal_id'   => $row["terminal_id"],
            'phone_no'      => $row["phone_no"],
            'trx_amount'    => $row["trx_amount"],
            'owner_nik'    => $row["owner_nik"]
        ];

        return QrisTransaction::updateOrCreate(['trx_id' => $row['trx_id']], $dataInsertOrUpdate);
    }

    public function getRowCount(): int
    {
        return $this->totalRows;
    }
}
