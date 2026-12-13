<?php defined('BLUDIT') or die('Bludit CMS.');

class Language extends dbJSON {
	public $data;
	public $db;
	public $currentLanguage;
	public $dates;
	public $unicodeChars;
	public $chain;

	function __construct($currentLanguage)
	{
		$this->data = array();
		$this->db = array();
		$this->currentLanguage = $currentLanguage;
		$this->dates = array();
		$this->unicodeChars = array();

		$current = array();
		$filename = PATH_LANGUAGES.$currentLanguage.'.json';
		if (Sanitize::pathFile($filename)) {
			$Tmp = new dbJSON($filename, false);
			$current = $Tmp->db;
		}

		$this->chain = array(basename(DEFAULT_LANGUAGE_FILE, '.json'));
		if (!empty($current['language-data']['parent'])) {
			$this->chain[] = $current['language-data']['parent'];
		}
		$this->chain[] = $currentLanguage;
		$this->chain = array_values(array_unique($this->chain));

		foreach (array_slice($this->chain, 0, -1) as $language) {
			$filename = PATH_LANGUAGES.$language.'.json';
			if (Sanitize::pathFile($filename)) {
				$Tmp = new dbJSON($filename, false);
				$this->db = array_merge($this->db, $Tmp->db);
			}
		}
		$this->db = array_merge($this->db, $current);

		// Language-data
		$this->data = $this->db['language-data'];
		unset($this->db['language-data']);

		// Dates
		if (isset($this->db['dates'])) {
			$this->dates = $this->db['dates'];
			unset($this->db['dates']);
		}

		// Unicode chars
		if (isset($this->db['unicode-chars'])) {
			$this->unicodeChars = $this->db['unicode-chars'];
			unset($this->db['unicode-chars']);
		}
	}

	public function locale()
	{
		if (isset($this->data['locale'])) {
			return $this->data['locale'];
		}

		return $this->currentLanguage;
	}

	public function currentLanguage()
	{
		return $this->currentLanguage;
	}

	public function currentLanguageShortVersion()
	{
		$current = $this->currentLanguage;
		$explode = explode('_', $current);
		return $explode[0];
	}

	// Return the translation, if the translation doesn't exist returns the English translation
	public function get($string)
	{
		$key = Text::lowercase($string);
		$key = Text::replace(' ', '-', $key);
		$key = Text::replace('.', '', $key);

		//file_put_contents(DEBUG_FILE, $key.PHP_EOL, FILE_APPEND);

		if (isset($this->db[$key])) {
			return $this->db[$key];
		}

		//$line = '"'.$key.'": "'.$string.'",';
		//file_put_contents(DEBUG_FILE, $line.PHP_EOL, FILE_APPEND);
		return $string;
	}

	// Returns translation
	public function g($string)
	{
		return $this->get($string);
	}

	// Print translation
	public function printMe($string)
	{
		echo $this->get($string);
	}

	// Print translation
	public function p($string)
	{
		echo $this->get($string);
	}

	// Add keys=>values to the current dicionary
	// This method don't overwrite the current value
	public function add($array)
	{
		$this->db = array_merge($this->db, $array);
	}

	// Returns the plugin-data or theme-data and the words of a plugin or theme, English words only fill the keys missing in the dictionary
	public function readExtension($directory)
	{
		$data = array();
		$words = array();
		foreach ($this->chain as $language) {
			$filename = $directory.'languages'.DS.$language.'.json';
			if (!Sanitize::pathFile($filename)) {
				continue;
			}
			$file = json_decode(file_get_contents($filename), true);
			if (!is_array($file)) {
				continue;
			}
			foreach (array('plugin-data', 'theme-data') as $key) {
				if (isset($file[$key]) && is_array($file[$key])) {
					$data = array_merge($data, $file[$key]);
				}
				unset($file[$key]);
			}
			if ($language.'.json' === DEFAULT_LANGUAGE_FILE && count($this->chain) > 1) {
				$file = array_diff_key($file, $this->db);
			}
			$words = array_merge($words, $file);
		}
		return array($data, $words);
	}

	// Text direction of the current language, rtl or ltr
	public function direction()
	{
		return (isset($this->data['direction']) && $this->data['direction'] === 'rtl') ? 'rtl' : 'ltr';
	}

	// Returns an array with all dictionaries
	public function getLanguageList()
	{
		$files = Filesystem::listFiles(PATH_LANGUAGES, '*', 'json');
		$tmp = array();
		foreach($files as $file) {
			$t = new dbJSON($file, false);
			if (isset($t->db['language-data']['native'])) {
				$native = $t->db['language-data']['native'];
				$locale = basename($file, '.json');
				$tmp[$locale] = $native;
			}
		}
		return $tmp;
	}

	// Returns array with all the dates and months
	public function getDates()
	{
		return $this->dates;
	}

	// Returns array with all the special characters from this language
	public function getunicodeChars()
	{
		return $this->unicodeChars;
	}
}