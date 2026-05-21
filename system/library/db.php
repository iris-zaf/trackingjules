<?php
/**
 * @package		OpenCart
 * @author		Daniel Kerr
 * @copyright	Copyright (c) 2005 - 2017, OpenCart, Ltd. (https://www.opencart.com/)
 * @license		https://opensource.org/licenses/GPL-3.0
 * @link		https://www.opencart.com
*/

/**
* DB class
*/
class DB {
	private $adaptor;
	public $queryDebug;
	/**
	 * Constructor
	 *
	 * @param	string	$adaptor
	 * @param	string	$hostname
	 * @param	string	$username
     * @param	string	$password
	 * @param	string	$database
	 * @param	int		$port
	 *
 	*/
	public function __construct($adaptor, $hostname, $username, $password, $database, $port = NULL) {
		$class = 'DB\\' . $adaptor;
		
		if (class_exists($class)) {
			$this->adaptor = new $class($hostname, $username, $password, $database, $port);
			$this->queryDebug = new QueryDebug();
			$this->queryDebug->init($this);
		} else {
			throw new \Exception('Error: Could not load database adaptor ' . $adaptor . '!');
		}
	}

	/**
     * 
     *
     * @param	string	$sql
	 * 
	 * @return	array
     */
	public function query($sql) {
		$result = $this->queryDebug->executeQuery( func_get_args(), debug_backtrace() ); 
		return $result;
		//return $this->adaptor->query($sql);
	}

	/**
     * 
     *
     * @param	string	$value
	 * 
	 * @return	string
     */
	public function escape($value) {
		return $this->adaptor->escape($value);
	}

	/**
     * 
	 * 
	 * @return	int
     */
	public function countAffected() {
		return $this->adaptor->countAffected();
	}

	/**
     * 
	 * 
	 * @return	int
     */
	public function getLastId() {
		return $this->adaptor->getLastId();
	}
	
	/**
     * 
	 * 
	 * @return	bool
     */	
	public function connected() {
		return $this->adaptor->connected();
	}
	
	
}

/** 
 * If the additional html should be displayed or hidden for the store front and the admin console respectively. 
 * If you are debugging on a live server you probably want to leave this to false at least for the store front.
 * Note that when the html is hidden you can still inspect it by using the developer tools of your browser (e.g. change the css attribute from display:none to display:block).
 * Set to 'true' to display the html, any other value to hide it. 
 */ 
 
	$ipaddress = '';
	if (getenv('HTTP_CLIENT_IP'))
		$ipaddress = getenv('HTTP_CLIENT_IP');
	else if(getenv('HTTP_X_FORWARDED_FOR')){
		$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		if ($first_ip_in_list = stristr($ipaddress, ',', true)){
			$ipaddress = $first_ip_in_list;
		}
	}else if(getenv('HTTP_X_FORWARDED'))
		$ipaddress = getenv('HTTP_X_FORWARDED');
	else if(getenv('HTTP_FORWARDED_FOR'))
		$ipaddress = getenv('HTTP_FORWARDED_FOR');
	else if(getenv('HTTP_FORWARDED'))
		$ipaddress = getenv('HTTP_FORWARDED');
	else if(getenv('REMOTE_ADDR'))
		$ipaddress = getenv('REMOTE_ADDR');
	else
		$ipaddress = 'UNKNOWN';
	
	//in case something else is comma too...
	$iparray = explode(",", $ipaddress );
	if( isset($iparray[0]) && !empty($iparray[0]) ){
		$ipaddress = $iparray[0];
	}

	// Parse with sections
	$ini_array = parse_ini_file(DIR_SYSTEM."library/debug.ini", true);
	//print_r($ini_array);exit;
		
	if (isset($ini_array['debug']['enable']) && $ini_array['debug']['enable']=='yes')
	{
		//var_dump($ini_array['debug']['front']);exit;
		$allowed_ips = explode(",",$ini_array['debug']['allowed_ips']);
		
		if ( in_array($ipaddress,$allowed_ips) && $ini_array['debug']['enable']=='yes' ) {
			//var_dump($ipaddress,$allowed_ips);
			define('DEBUG_ENABLE', 'yes');
		}else{
			define('DEBUG_ENABLE', 'no');
		}
		define('DEBUG_FRONT_DISPLAY', $ini_array['debug']['front']);
		define('DEBUG_BACK_DISPLAY', $ini_array['debug']['backend']);
	}else{
		define('DEBUG_ENABLE', 'no');
		define('DEBUG_FRONT_DISPLAY', 'false');
		define('DEBUG_BACK_DISPLAY', 'false');
	}

//var_dump(DEBUG_BACK_DISPLAY);exit;

/** 
 * If writing in the opencart's log file ([OPENCART_ROOT]\system\storage\logs\error.log) is enabled or not. Only failures will be logged so enable this 
 * only if you troubleshoot the module itself (i.e. because it is not working). Note that some requests (i.e. ajax requests) are expected to fail.
 * Also note that even if logging is enabled there is a log statement at the end of the file that prints the text that was searched (i.e. the whole html page) that is commented-out.
 * This produces a lot of text and you should enable it manually if the module is not working for you. 
 * Review the log from the file directly not from the opencart administration console because it truncates long output. The text will be inside pseudo tags: [SEARCHED TEXT]....[/SEARCHED TEXT]
 * Set to 'true' to enable logging, any other value to disable it
 */ 
 
define('DEBUG_LOGGING', 'false');

/** 
 * If the queries should be formatted by inserting a <br>  before specific keywords. (See DEBUG_FORMAT_KEYWORDS).
 * Set to 'true' to format, any other value to disable this feature.
 */ 
define('DEBUG_FORMAT', 'true');

/** 
 * If the sql keywords should be decorated with color for readability purposes. (See DEBUG_SQL_KEYWORDS).
 * Set to 'true' to decorate, any other value to disable this feature.
 */ 
define('DEBUG_COLOR_DECORATE', 'true');

/** 
 * Keywords that will cause the query's text to change line (i.e. a <br> will be inserted before the keyword). This value is ignored if DEBUG_FORMAT is disabled.
 * Set to a list of keywords separated by the '|' character so the string to be valid regular expression.
 */ 
define('DEBUG_FORMAT_KEYWORDS', 'from|order by|where|inner join|left join|right join');

/** 
 * Keywords that will be decorated with color (i.e. a <span> will wrap each keyword). This value is ignored if DEBUG_COLOR_DECORATE is disabled.
 * Set to a list of keywords separated by the '|' character so the string to be valid regular expression.
 */ 
define('DEBUG_SQL_KEYWORDS', 'select|delete|update|count|as|from|and|order by|or|where|inner join|left join|right join|join|group by|having|on|asc|desc|limit|set');

      	
class QueryDebug {
	private $queries = array();
	private $hasTwoArguments = false;
	private $database = null;

	public function init($db_instance) {
		// - versions < 2.2 have a field 'db' where query() is called with the sql text only i.e. no additional params
		// - versions >= 2.2 have a field 'adaptor' where query() is called with the sql text and additional params
		// - versions >= 3 have a field 'adaptor' where query() is called with the sql text again without additional params

		// get a reference to the database instance. 
		$reflectionClass = new ReflectionClass('DB');
		$propertyName = property_exists('DB', 'db') ? 'db' : 'adaptor';
		$property = $reflectionClass->getProperty($propertyName);
		$property->setAccessible(true);

		// Note: for this to work, this method should be called *after* the field is set to a value
		$this->database = $property->getValue($db_instance);
	
		// decide if the query method is the one-arg or two args version
		$rm = new ReflectionMethod('DB', 'query');
		if ($rm->getNumberOfParameters() > 1) {
			$this->hasTwoArguments = true;
		}
	}
		
    public function clear() {
    	$this->queries = array();
    }
		
	public function executeQuery($params, $backtrace) {
			// the first argument is the sql to execute
			$text_sql = $params[0];

	$time_start = microtime(true);
			if (!$this->hasTwoArguments) {
				$result = $this->database->query($text_sql);
			} else {
				// if there are two arguments the second is an array of query params
				$result = $this->database->query($text_sql, $params[1]);
			}
			$time_end = microtime(true);
			
			$this->queries[] = array('text' => $text_sql, 'duration' => ($time_end - $time_start), 'backtrace' => $backtrace);
			return $result;
	}
    
    public function toHtml() {
		
		$uri = $_SERVER['REQUEST_URI'];
		if (strpos($uri , 'token') !== false && strpos($uri , 'admin') !== false){
			$is_admin = '/admin';
		}else{
			$is_admin = false;
		}
    
    	$should_show = ($is_admin && DEBUG_BACK_DISPLAY == 'true') || (!$is_admin && DEBUG_FRONT_DISPLAY == 'true');
    	$should_format = DEBUG_FORMAT == 'true';
    	$should_decorate = DEBUG_COLOR_DECORATE == 'true';
    	
    	$out = '<style type="text/css">' ."\n";
    	$out .= ".queries .total { font-weight: bold; margin: 0px 10px 10px 95px; border-bottom: 1px solid #bbbbbb;} " ."\n";
    	$out .= ".queries { " . ($should_show ? "" : " display:none; ") . " font-family: monospace; white-space: pre-wrap; padding: 0px 15px 0px 0px; margin-top: 35px; background-color: #f5f5f5; } " ."\n";
    	$out .= ".qrow { white-space: nowrap; width: 100%; margin-bottom: 8px; /*border-top: 1px solid #bbbbbb;*/ } " ."\n";
			$out .= ".queries .count { float:left; width: 80px; padding: 4px; /*border: 1px solid #bbbbbb; background-color: #f6f6f6;*/ text-align: right; } " ."\n";
			$out .= ".query, .file  { white-space: normal; background-color: #efefef; margin-left: 90px; padding: 4px; border: 1px solid #bbbbbb; } " ."\n";
			$out .= ".file  { border-top: 0px; } " ."\n";
			$out .= ".keyword { color:blue; } " ."\n";
    	$out .= "</style>\n";

			$total_time = 0.0;
			foreach($this->queries as $q) {
				$total_time += $q['duration'];
			}
			
			$milliseconds = $total_time;
			// Convert milliseconds to seconds with PHP_ROUND_HALF_UP.
			$seconds = round($milliseconds / 1000, 0, PHP_ROUND_HALF_UP);
			 
			// Calculate hours, minutes, and seconds
			$hours = floor($seconds / 3600);
			$seconds %= 3600;
			$minutes = floor($seconds / 60);
			$seconds %= 60;
		
			// Format the result in "H:i:s" format.
			$timeFormat = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
			 
			//echo $timeFormat;
			$out .= '<div class="queries">';
			$out .= '<div class="total">Queries: ' . count($this->queries) . ', Total time: ' . number_format($total_time * 1000, 3) . ' ms timeformat:['.$timeFormat.'] [<a id="query-sort-time" href="#">By time</a>] [<a id="query-sort-id" href="#">By id</a>] [<a id="query-sort-file" href="#">By file</a>]</div>';
			$count = 1;
			
			// add the \b character to each keyword to restrict the search/replace on word boundaries
			$format_pattern = $should_format ? "\b" . str_replace("|", "\b|\b", DEBUG_FORMAT_KEYWORDS) . "\b" : "";
			$decorate_pattern = $should_decorate ? "\b" . str_replace("|", "\b|\b", DEBUG_SQL_KEYWORDS) . "\b" : "";
			
			foreach($this->queries as $q) {
				$sql = $q['text'];
				
				if ($should_format) {
					$sql = preg_replace('/(' . $format_pattern . ')/i', '<br>$1', $sql);
				}
				if ($should_decorate) {
					$sql = preg_replace('/(' . $decorate_pattern . ')/i', '<span class="keyword">$1</span>', $sql);
				}
				
				$out .= '<div class="qrow"><div id= "c' .$count. '" class="count">' . $count . ' <strong>(' . number_format($q['duration'] * 1000, 3) . ')</strong> ' . '</div> <div id="q' .$count. '" class="query">' . $sql . '</div><div id="l' .$count. '" class="file">' .$q['backtrace'][0]['file']. ':' .$q['backtrace'][0]['line'] . '</div></div>';
				$count++;
			}
			$out .= '</div>' . "\n";
			
			$out .= ' <script type="text/javascript">' ."\n";
			$out .= '   // returns a click handler that will sort the rows of the queries div tag using an appropriate comparator' ."\n";
			$out .= '   function newClickHandler(comparator) {' ."\n";
			$out .= '     return function(e) {' ."\n";
			$out .= '       e.stopPropagation();' ."\n";
			$out .= '       var sorted = $(".qrow").sort( comparator );' ."\n";
			$out .= '       $(".queries.qrow").remove(); ' ."\n";
			$out .= '       $(".queries").append(sorted); ' ."\n";
			$out .= '       return false;' ."\n";
			$out .= '     }' ."\n";
			$out .= '   };' ."\n";
			
			$out .= '   // time descending ' ."\n";
			$out .= '   function comparatorTime(a, b) {' ."\n";
			$out .= "         var t1 = $(a).find('.count strong').prop('innerHTML'); \n";
			$out .= "         var t2 = $(b).find('.count strong').prop('innerHTML'); \n";
			$out .= "         t1 = t1.replace(/\(|\)/g, '') ;  \n";
			$out .= "         t2 = t2.replace(/\(|\)/g, '') ;  \n";
			$out .= "         t1 = parseFloat(t1) || 0.0;  \n";
			$out .= "         t2 = parseFloat(t2) || 0.0;  \n";
			$out .= "         var d = t2 - t1; \n";
			$out .= "         return d;\n";
			$out .= '   };' ."\n";
			
			$out .= '   // id ascending ' ."\n";
			$out .= '   function comparatorId(a, b) {' ."\n";
			$out .= "         var t1 = $(a).find('.count').prop('id').replace('c', '') || 0; \n";
			$out .= "         var t2 = $(b).find('.count').prop('id').replace('c', '') || 0; \n";
			$out .= "         var d = t1 - t2; \n";
			$out .= "         return d;\n";
			$out .= '   };' ."\n";

			$out .= '   // file ascending ' ."\n";
			$out .= '   function comparatorFile(a, b) {' ."\n";
			$out .= "         var t1 = $(a).find('.file').prop('innerHTML');\n";
			$out .= "         var t2 = $(b).find('.file').prop('innerHTML');\n";
			$out .= "         var d = t1.localeCompare(t2);\n";
			$out .= "         return d;\n";
			$out .= '   };' ."\n";
			
			$out .= '  $("#query-sort-time").click( newClickHandler(comparatorTime) );' ."\n"; 
			$out .= '  $("#query-sort-id").click( newClickHandler(comparatorId) );' ."\n"; 
			$out .= '  $("#query-sort-file").click( newClickHandler(comparatorFile) );' ."\n"; 
			$out .= "</script>";
			
			return $out;
    }
		
	public static function modifyResponse($registry) {
		if (DEBUG_ENABLE=='no')
		{
			return;
		}
		$response = $registry->get('response');
		$db = $registry->get('db');
		$log = $registry->get('log');
		
		if ( !property_exists($db, 'queryDebug') ) {
			if (DEBUG_LOGGING === 'true') {
				$log->write('Debug DB queries: Could not find new field in the DB class. Check the xml modification error log for failures');
			}
			return;
		}
		
		$out = $response->getOutput();
        	
      // we inject the extra html only in html responses 
      $pos = strpos($out, '</body>');
			if ($pos > 0) {
	        $debug = $db->queryDebug->toHtml();
	        $out = substr_replace($out, $debug . '</body>', $pos, 7);
	        $response->setOutput($out);
	    } else {
	        if (DEBUG_LOGGING === 'true') {
						$log->write('Debug DB queries: Could not find </body> tag in response for uri: ' . $_SERVER['REQUEST_URI'] . '. (Uncomment the next log statement in the xml modification file, to see the actual text that was searched)');
						//$log->write('Debug DB queries: [SEARCHED TEXT]' . $out . '[/SEARCHED TEXT]');
					}
	    }
	}
}