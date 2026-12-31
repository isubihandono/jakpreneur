<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Builder;
use Yajra\Oci8\Query\OracleBuilder as Builder;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class DataTableExportOracle implements FromCollection, WithHeadings, WithColumnFormatting, WithMapping
{
  protected $headings;

  protected $query;

  protected $columns;

  protected $column_format;

  protected $mapping;

  public function __construct(array $headings, Builder $query, array $columns, array $column_format = [], $mapping=false)
  {
    $this->headings = $headings;
    $this->query = $query;
    $this->columns = $columns;
    $this->column_format = $column_format;
    $this->mapping = $mapping;
  }

  public function headings() : array
  {
    return $this->headings;
  }

  public function collection()
  {
    return $this->query->get($this->columns)->each(function (Model $item) {
      return $item->setAppends([]);
    });
  }

  public function columnFormats() : array
  {
    return $this->column_format;
  }

  public function map($row) : array
  {
    if (is_callable($this->mapping))
    {
      return call_user_func_array($this->mapping,[$row]);
    }

    return $row->toArray();
  }
}
