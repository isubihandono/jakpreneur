<?php

use App\Models\Skpd;
use App\Models\Tahapan;
use App\Utils\MailValidator;
use Illuminate\Database\Eloquent\Model;

if (! function_exists('is_skpd')) {
  /**
   * Return the route to the "home" page depending on authentication/authorization status.
   *
   * @return string
   */
  function is_skpd($kode)
  {
    $skpd = Skpd::where('kode',$kode)->first();
    $is_skpd = $skpd ? $skpd->is_skpd : false;

    return $is_skpd;
  }
}

if (! function_exists('encrypt_hashid')) {
  /**
   * Return the route to the "home" page depending on authentication/authorization status.
   *
   * @return string
   */
  function encrypt_hashid($id)
  {
		$length = config('hashslug.minSlugLength', 5);

    $alphabet = config('hashslug.alphabet', 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890');
    $salt = config('hashslug.appsalt', config('app.key'));
    $salt = hash('sha256', $salt);

    $hashIds = new \Hashids\Hashids($salt, $length, $alphabet);

    return $hashIds->encode($id);
  }
}

if (! function_exists('decrypt_hashid')) {
  /**
   * Return the route to the "home" page depending on authentication/authorization status.
   *
   * @return string
   */
  function decrypt_hashid($slug)
  {
		$length = config('hashslug.minSlugLength', 5);

    $alphabet = config('hashslug.alphabet', 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890');
    $salt = config('hashslug.appsalt', config('app.key'));
    $salt = hash('sha256', $salt);

    $hashIds = new \Hashids\Hashids($salt, $length, $alphabet);
		$decoded = $hashIds->decode($slug);

		if(! isset($decoded[0])){
			return null;
		}

		return (int) $decoded[0];
  }
}

if (! function_exists('include_route_files')) {

  /**
   * Loops through a folder and requires all PHP files
   * Searches sub-directories as well.
   *
   * @param $folder
   */
  function include_route_files($folder)
  {
      try {
          $rdi = new recursiveDirectoryIterator($folder);
          $it = new recursiveIteratorIterator($rdi);

          while ($it->valid()) {
              if (! $it->isDot() && $it->isFile() && $it->isReadable() && $it->current()->getExtension() === 'php') {
                  require $it->key();
              }

              $it->next();
          }
      } catch (Exception $e) {
          echo $e->getMessage();
      }
  }
}

if (! function_exists('home_route')) {
    /**
     * Return the route to the "home" page depending on authentication/authorization status.
     *
     * @return string
     */
    function home_route()
    {
        // if (Gate::allows('access backend')) {
        if (Auth::check()) {
            return route('admin.home');
        }

        return route('home');
    }
}

if (! function_exists('is_admin_route')) {
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return bool
     */
    function is_admin_route(Illuminate\Http\Request $request)
    {
        $action = $request->route()->getAction();

        return 'App\Http\Controllers\Backend' === $action['namespace'];
    }
}

if (! function_exists('image_template_url')) {
    /**
     * @param $template
     * @param $imagePath
     *
     * @return string
     */
    function image_template_url($template, $imagePath)
    {
        $imagePath = str_replace('/storage', '', $imagePath);

        return url(config('imagecache.route')."/{$template}{$imagePath}");
    }
}

if (! function_exists('localize_url')) {
    function localize_url($locale = null, $attributes = [], Model $translatable = null)
    {
        $url = null;

        if ($translatable && method_exists($translatable, 'getTranslation')) {
            /** @var \Spatie\Translatable\HasTranslations $translatable */
            if ($slug = $translatable->getTranslation('slug', $locale)) {
                $url = route(Route::current()->getName(), ['post' => $slug]);
            } else {
                $url = route('home');
            }
        }

        return LaravelLocalization::getLocalizedURL($locale, $url, $attributes, true);
    }
}

if (! function_exists('get_tahapan_id')) {
  function get_tahapan_id($urutan)
  {
      $tahapan = Tahapan::where('urutan',$urutan)->first();

      return optional($tahapan)->id;
  }
}

if (! function_exists('get_all_tahapan')) {
  function get_all_tahapan()
  {
    $tahapan = \DB::table('ref_tahapan')->select('id', 'urutan', 'nama')->where('active', 1)->get();
    return $tahapan;
  }
}

if (! function_exists('get_all_tahapan_seleksi')) {
  function get_all_tahapan_seleksi()
  {
    $tahapan = \DB::table('ref_tahapan_seleksi')->select('id', 'urutan', 'nama')->where('active', 1)->get();
    return $tahapan;
  }
}

if (!function_exists("jsend_error")) {
  /**
   * @param string $message Error message
   * @param string $code Optional custom error code
   * @param string | array $data Optional data
   * @param int $status HTTP status code
   * @param array $extraHeaders
   * @return \Illuminate\Contracts\Routing\ResponseFactory|\Symfony\Component\HttpFoundation\Response
   */
  function jsend_error($message, $code = null, $data = null, $status = 500, $extraHeaders = [])
  {
      $response = [
          "status" => "error",
          "message" => $message
      ];
      !is_null($code) && $response['code'] = $code;
      !is_null($data) && $response['data'] = $data;
      return response()->json($response, $status, $extraHeaders);
  }
}
if (!function_exists("jsend_fail")) {
  /**
   * @param array $data
   * @param int $status HTTP status code
   * @param array $extraHeaders
   * @return \Illuminate\Contracts\Routing\ResponseFactory|\Symfony\Component\HttpFoundation\Response
   */
  function jsend_fail($data, $message=null, $status = 400, $extraHeaders = [])
  {
      $response = [
          "status" => "fail",
          "data" => $data
      ];
      !is_null($message) && $response['message'] = $message;

      return response()->json($response, $status, $extraHeaders);
  }
}
if (!function_exists("jsend_success")) {
  /**
   * @param array | Illuminate\Database\Eloquent\Model $data
   * @param int $status HTTP status code
   * @param array $extraHeaders
   * @return \Illuminate\Contracts\Routing\ResponseFactory|\Symfony\Component\HttpFoundation\Response
   */
  function jsend_success($data, $message=null, $status = 200, $extraHeaders = [])
  {
      $response = [
          "status" => "success",
          "data" => $data
      ];
      !is_null($message) && $response['message'] = $message;
      return response()->json($response, $status, $extraHeaders);
  }
}

/**
 * Clean and trim string
 */
if (!function_exists('clean_and_trim')) {
  /**
   * Clean and trim string
   *
   * @param String $sentence
   * @return String
   */
  function clean_and_trim($sentence)
  {
    if (strlen($sentence) == 0) return $sentence;
    return trim(preg_replace('/\s+/', ' ', str_replace("\n", '', $sentence)));
  }
}

if (!function_exists('encrypt_params')) {
  function encrypt_params($id)
  {
    $hashIds = new \Hashids\Hashids(base64_encode(config('app.name')), 5);
    $temp = bin2hex($id);
    return $hashIds->encodeHex($temp);
  }
}

if (!function_exists('decrypt_params')) {
  function decrypt_params($params)
  {
    $hashids = new \Hashids\Hashids(base64_encode(config('app.name')), 5);
    $decode = $hashids->decodeHex($params);
    $params = collect(json_decode(pack("H*", $decode)));
    return $params;
  }
}

if (!function_exists('array_splice_after_key')) {
  function array_splice_after_key($array, $key, $array_to_insert)
  {
    $key_pos = array_search($key, array_keys($array));
    if ($key_pos !== false) {
      $key_pos++;
      $second_array = array_splice($array, $key_pos);
      $array = array_merge($array, $array_to_insert, $second_array);
    }
    return $array;
  }
}

if (!function_exists('toSqlQuery')) {
  function toSqlQuery($query)
  {
    $result = str_replace_array('?', $query->getBindings(), $query->toSql());
    return $result;
  }
}

if (!function_exists("getIp")) {
  /**
   * Get IP address.
   *
   */
  function getIp()
  {
    foreach (array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR') as $key) {
      if (array_key_exists($key, $_SERVER) === true) {
        foreach (explode(',', $_SERVER[$key]) as $ip) {
          $ip = trim($ip); // just to be safe
          if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
            return $ip;
          }
        }
      }
    }
    return request()->ip(); // it will return server ip when no client ip found
  }
}

if (!function_exists("get_numerics")) {
  /**
   * Get numeric on string
   *
   */
  function get_numerics($str) {
    preg_match_all('/\d+/', $str, $matches);
    return (int) array_pop($matches[0]);
  }
}

if (!function_exists("get_strings")) {
  /**
   * Get string only
   *
   */
  function get_strings($str) {
    preg_match_all('/[a-zA-Z]+/', $str, $matches);
    return implode(' ', $matches[0]);
  }
}


if (!function_exists("custom_array_merge")) {
  function custom_array_merge(array $array1, array $array2)
  {
    $merged = $array1;

    foreach ($array2 as $key => &$value) {
      if (is_array($value) && isset($merged[$key]) && is_array($merged[$key])) {
        $merged[$key] = custom_array_merge($merged[$key], $value);
      } else if (is_numeric($key)) {
        if (!in_array($value, $merged)) {
          $merged[] = $value;
        }
      } else {
        $merged[$key] = $value;
      }
    }

    return $merged;
  }
}

if (!function_exists("validate_email")) {
  function validate_email($email)
  {
    $mailValidate = new MailValidator($email);
    $validate = $mailValidate->validate();
    $res = is_array($validate) ? $validate['error'] : $validate;
    return ['status' => !is_array($validate), 'value' => $res];
  }
}

/**
 * Translate prepared statement to ready execute statement
 */
if (!function_exists('getQueries')) {
  function getQueries($builder)
  {
    $addSlashes = str_replace('?', "'?'", $builder->toSql());
    return vsprintf(str_replace('?', '%s', $addSlashes), $builder->getBindings());
  }
}

/**
 * Set Agama from Profil Peserta
 */
if (!function_exists('setAgamaPeserta')) {
  function setAgamaPeserta(String $agama) : array {
    $dataAgama = ['id' => null, 'label' => null];
    // 1 = Islam
    // 2 = Kristen
    // 3 = Katolik
    // 4 = Hindu
    // 5 = Budha
    // 6 = Konghucu
    // lainnya = 0
    if($agama == 'Islam') {
      $dataAgama = ['id' => 1, 'label' => 'Islam'];
    } else if($agama == 'Kristen' || $agama == 'Kristen Protestan') {
      $dataAgama = ['id' => 2, 'label' => 'Kristen'];
    } else if($agama == 'Katholik' || $agama == 'Katolik') {
      $dataAgama = ['id' => 3, 'label' => 'Katolik'];
    } else if($agama == 'Hindu') {
      $dataAgama = ['id' => 4, 'label' => 'Hindu'];
    } else if($agama == 'Budha' || $agama == 'Buddha') {
      $dataAgama = ['id' => 5, 'label' => 'Budha'];
    } else if($agama == 'Kong Hu Cu' || $agama == 'Khonghucu') {
      $dataAgama = ['id' => 6, 'label' => 'Konghucu'];
    } else {
      $dataAgama = ['id' => 0, 'label' => 'Aliran Kepercayaan'];
    }
    return $dataAgama;
  }
}

/**
 * Set Status Perkawinan from Profil Peserta
 */
if (!function_exists('setStatusPerkawinan')) {
  function setStatusPerkawinan(String $statusKawin) : array {
    $dataStatusPerkawinan = ['id' => null, 'label' => null];
    switch ($statusKawin) {
      case 'Kawin':
        $dataStatusPerkawinan = ['id' => 1, 'label' => 'Kawin'];
        break;
      case 'Belum Kawin':
        $dataStatusPerkawinan = ['id' => 2, 'label' => 'Belum Kawin'];
        break;
      case 'Cerai Hidup':
        $dataStatusPerkawinan = ['id' => 3, 'label' => 'Cerai'];
        break;
      case 'Cerai Hidup':
        $dataStatusPerkawinan = ['id' => 3, 'label' => 'Cerai'];
        break;

      default:
        $dataStatusPerkawinan = ['id' => 2, 'label' => 'Belum Kawin'];
        break;
    }
    return $dataStatusPerkawinan;
  }
}

if (!function_exists('phone_format')) {
  function phone_format($nomorhp){
    //Terlebih dahulu kita trim dl
    $nomorhp = trim($nomorhp);
    //bersihkan dari karakter yang tidak perlu
    $nomorhp = strip_tags($nomorhp);
    // Berishkan dari spasi
    $nomorhp = str_replace(" ", "", $nomorhp);
    // bersihkan dari bentuk seperti  (022) 66677788
    $nomorhp = str_replace("(", "", $nomorhp);
    // bersihkan dari format yang ada titik seperti 0811.222.333.4
    $nomorhp = str_replace(".", "", $nomorhp);

    //cek apakah mengandung karakter + dan 0-9
    if (!preg_match('/[^+0-9]/', trim($nomorhp))) {
      // cek apakah no hp karakter 1-3 adalah +62
      if (substr(trim($nomorhp), 0, 3) == '+62') {
        $nomorhp = trim($nomorhp);
      }
      // cek apakah no hp karakter 1 adalah 0
      elseif (substr($nomorhp, 0, 1) == '0') {
        $nomorhp = '+62' . substr($nomorhp, 1);
      }
    }
    return $nomorhp;
  }
}

if (!function_exists('bank_dki_only')) {
  function bank_dki_only($data) {
    $arrayBankDKI = [];
    if ($data) {
      foreach ($data->getData()->result as $r) {
        if($r->bank_name == 'BANK DKI') {
          array_push($arrayBankDKI, $r);
        }
      }
      return response()->json(array('result' => array_values($arrayBankDKI)));
    }
    return $data;    
  }
}

