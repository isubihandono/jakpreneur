<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\FromArray;

class DataTableExportCustom implements FromArray, WithHeadings, WithColumnFormatting, WithMapping
{
  protected $headings;

  protected $res_array;

  protected $columns;

  protected $column_format;

  protected $mapping;

  public function __construct(array $headings, array $res_array, array $columns, array $column_format = [], $mapping=false)
  {
    $this->headings = $headings;
    $this->res_array = $res_array;
    $this->columns = $columns;
    $this->column_format = $column_format;
    $this->mapping = $mapping;
  }

  public function headings() : array
  {
    return $this->headings;
  }

  // public function collection()
  // {
  //   // $q = $this->res_array;
  //   return $this->res_array->get($this->columns)->each(function (Model $item) {
  //     return $item->setAppends([]);
  //   });
  // }

  public function array(): array
  {
      return $this->res_array;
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

    // return $row->toArray();
    return $row;
  }
}
