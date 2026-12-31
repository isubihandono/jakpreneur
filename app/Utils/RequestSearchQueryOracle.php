<?php

namespace App\Utils;

use Illuminate\Http\Request;
use App\Exports\DataTableExportOracle;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;


class RequestSearchQueryOracle
{
  /**
   * @var \Request
   */
  private $request;
  private $query;
  
  public function __construct(Request $request, $query, $searchables = [])
  {
   
  // dd($query);

    $this->request = $request;
    $this->query = $query;
    
    $this->initializeQuery($searchables);
  }

  /**
   * @param array $searchables
   */
  public function initializeQuery($searchables = [])
  {
    if ($column = $this->request->get('column')) {
      $this->query->orderBy(
        $column,
        $this->request->get('direction') ?? 'asc'
      );
    }
    if ($search = $this->request->get('search')) {
      $this->query->where(function ($query) use ($searchables, $search) {
          foreach ($searchables as $key => $searchableColumn) {
            // $query->orWhere(
            //   $searchableColumn,
            //   'like',
            //   "%$search%"
            // );
            $query->orWhereRaw(
              "UPPER(".$searchableColumn.") like "."'%".strtoupper($search)."%'"
            );
          }
      });
    }
  }

  /**
   * @param $columns
   *
   * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
   */
  public function result($columns=[])
  {
    $paging = $this->request->get('paging', "true") || $this->request->has('page');
    if ($paging=="true")
    {
      // return $this->query->paginate($this->request->get('perPage'), $columns);
      return $this->query->paginate($this->request->get('perPage'));
    }
    $data = $this->query->get();
    // return ['data'=>$data,'total'=>$data->count()];
    return $data;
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
      new DataTableExportOracle($headings, $this->query, $columns,$formats,$mapping),
      "$fileName-export-$currentDate.xlsx"
    );
  }

  public function eachExport($data)
  {
    foreach ($data as $row) {
      yield $row;
    }
  }

  public function fastExport($columns, $fileName)
  {
    $currentDate = date('dmY-His');
    $data = $this->eachExport($columns);
    // dd($data);
    return (new FastExcel($data))->download("$fileName-export-$currentDate.xlsx");
  }
}
