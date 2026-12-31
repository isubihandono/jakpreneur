<?php

use ParseCsv\Csv;

/**
 * Get raw data from CSV Files on /src/data/csv.
 */
class CsvDataGetter
{
    /**
     * Raw Data file path.
     *
     * @return string
     */
    protected static $path = __DIR__.'/data';

    /**
     * Get provinces data.
     *
     * @return array
     */
    public static function getDataProvinsi()
    {
        $result = self::getCsvData(self::$path.'/provinsi.csv');

        return $result;
    }

    /**
     * Get regencies data.
     *
     * @return array
     */
    public static function getDataKabupaten()
    {
        $result = self::getCsvData(self::$path.'/kabupaten.csv');

        return $result;
    }

    /**
     * Get districts data.
     *
     * @return array
     */
    public static function getDataKecamatan()
    {
        $result = self::getCsvData(self::$path.'/kecamatan.csv');

        return $result;
    }

    /**
     * Get villages data.
     *
     * @return array
     */
    public static function getDataKelurahan()
    {
        $result = self::getCsvData(self::$path.'/kelurahan.csv');

        return $result;
    }

    /**
     * Get Data from CSV.
     *
     * @param string $path File Path.
     *
     * @return array
     */
    public static function getCsvData($path = '')
    {
        $csv = new Csv($path);

        return $csv->data;
    }
}
