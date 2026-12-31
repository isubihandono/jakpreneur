<?php

namespace App\Utils;

use Illuminate\Http\Request;
use App\Exports\DataTableExportCustom;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Support\Collection;

class RequestSearchQueryCustom
{
  /**
   * @var \Request
   */
  private $request;

  /**
   * @var \Illuminate\Database\Eloquent\Builder
   */
  private $res_array;

  public function __construct(Request $request, array $res_array, $searchables = [])
  {
    $this->request = $request;
    $this->res_array = $res_array;

    // $this->initializeQuery($searchables);
  }

  private function getLocalizedColumn(Model $model, $column)
  {
    if (property_exists($model, 'translatable') && \in_array($column, $model->translatable, true)) {
      $locale = app()->getLocale();

      return "$column->$locale";
    }

    return $column;
  }

  /**
   * @param $columns
   *
   * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
   */
  public function result($columns)
  {
    $paging = $this->request->get('paging', "true");
    if ($paging=="true")
    {
      return $this->res_array->paginate($this->request->get('perPage'), $columns);
    }
    $data = $this->res_array->get();
    return ['data'=>$data,'total'=>$data->count()];
  }

  /**
   * @param       $columns
   * @param array $headings
   * @param       $fileName
   *
   * @throws \PhpOffice\PhpSpreadsheet\Exception
   * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
   *
   * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
   */
  public function export($columns, $headings, $fileName, $formats=[],$mapping=false)
  {
    $currentDate = date('dmY-His');

    return Excel::download(
      new DataTableExportCustom($headings, $this->res_array, $columns,$formats,$mapping),
      "$fileName-export-$currentDate.xlsx"
    );
  }
}
