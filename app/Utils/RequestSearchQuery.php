<?php

namespace App\Utils;

use Illuminate\Http\Request;
use App\Exports\DataTableExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Rap2hpoutre\FastExcel\FastExcel;

class RequestSearchQuery
{
  /**
   * @var \Request
   */
  private $request;

  /**
   * @var \Illuminate\Database\Eloquent\Builder
   */
  private $query;

  public function __construct(Request $request, Builder $query, $searchables = [])
  {
    $this->request = $request;
    $this->query = $query;

    $this->initializeQuery($searchables);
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
   * @param array $searchables
   */
  public function initializeQuery($searchables = [])
  {
    $model = $this->query->getModel();
    if ($column = $this->request->get('column')) {
      $this->query->orderBy(
        $this->getLocalizedColumn($model, $column),
        $this->request->get('direction') ?? 'asc'
      );
    }

    if ($search = $this->request->get('search')) {
      $this->query->where(function (Builder $query) use ($model, $searchables, $search) {
        if (property_exists($model, 'translatable') && \in_array($column, $model->translatable, true))
        {
          foreach ($searchables as $key => $searchableColumn) {
            $query->orWhere(
              $this->getLocalizedColumn($model, $searchableColumn),
              'like',
              "%{$search}%"
            );
          }
        }else
        {
          foreach ($searchables as $key => $searchableColumn) {
            $query->orWhere(
              $searchableColumn,
              'like',
              "%$search%"
            );
          }
        }
      });
    }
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
      return $this->query->paginate($this->request->get('perPage'), $columns);
    }
    $data = $this->query->get();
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
      new DataTableExport($headings, $this->query, $columns,$formats,$mapping),
      "$fileName-export-$currentDate.xlsx"
    );
  }

  public function fastExport($columns, $fileName)
  {
    $currentDate = date('dmY-His');

    return (new FastExcel($columns))->download("$fileName-export-$currentDate.xlsx");
  }
}
