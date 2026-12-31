<?php
namespace App\Utils;

use Log;

class MailValidator {
	public
		$email,
		$name,
		$host,
		$blacklist,
		$error;

	public function __construct($email=''){
		#email dipecah menjadi name dan host
		$pecah = explode('@', $email);
		if(count($pecah) == 2){
			$this->name = $pecah[0];
			$this->host = $pecah[1];
		}

		#langsung jalankan reformat gmail (menghilangkan titik khusus di host gmail)
		self::reformatGmail($email);

		#kalau punya file blacklist sendiri juga bisa dipakai
		$file = resource_path('/').env('SPAMMER_BLACKLIST_LOCAL', '');
		if(!is_file($file)){
			#source default asli
			$file = env('SPAMMER_BLACKLIST');
		}

    $aContext = array(
      'http' => array(
        'proxy'           => 'tcp://'.env('HTTP_PROXY'),
        'request_fulluri' => true,
      ),
    );
    $cxContext = stream_context_create($aContext);

		$this->blacklist = file_get_contents($file, false, $cxContext);
	}

	protected function reformatGmail(){
		if($this->host == 'gmail.com'){
			//abaikan seluruh tanda titik jika ada
			$formattedName = str_replace('.', '', $this->name);
			$this->email = $formattedName . '@' . $this->host;
		}
		else{
			$this->email = $this->name . '@' . $this->host;
		}
	}


	public function validate(){
		self::basic_validation();
		self::check_dns();
		self::check_blacklist();

		#jika tidak ada error ditemukan, return email yang sudah direformat
		if(!$this->error){
			return $this->email;
		}
		else{
			return [
				'error' => $this->error
			];
		}
	}

	#validasi dasar untuk mengecek apakah email sudah diinput dalam format yang sesuai atau tidak
	protected function basic_validation(){
		$cek = filter_var($this->email, FILTER_VALIDATE_EMAIL);
		if(!$cek){
			$this->error = 'Format email tidak valid';
		}
	}

	#memeriksa apakah host pada email yang diinputkan masuk ke blacklist atau tidak
	protected function check_blacklist(){
		$list = preg_split("/[\r\n]+/", $this->blacklist);
		if(in_array($this->host, $list)){
			$this->error = 'Host email yang anda gunakan tidak diperkenankan, silakan gunakan email lain.';
		}
		return false;
	}

	#memeriksa apakah host pada email yang diinputkan merupakan website yang aktif, atau website tidak aktif
	protected function check_dns(){
		if(strlen($this->host) > 0){
			if(checkdnsrr($this->host, 'MX')){
				return false;
			}
		}
		$this->error = 'Host email anda tidak valid, silakan cek kembali.';
	}

}
