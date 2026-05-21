<?php

$_["code"] = "Code";
$_["rows"] = "rows";
$_["ms"] = "ms";
$_["manual"] = "Manual";
$_["only_queries_containing"] = "Only queries containing ";
$_["apply"] = "Apply";

$_["filtered_queries_text"] = "<span class=\"profiler-queries-left\"></span> queries / %s total, <span class=\"profiler-queries-duration\"></span> ms / %s ms total";

$_["no_trace"] = "[happened before `session`, not measured, not traced, see built-in Manual for instructions]";

$_["manual_general_heading"] = "Short Manual";

$_["manual_cookies_heading"] = "Concerning [happened before `session`, not measured...]";

$_["manual_cookies"] = "
	Why are some events and queries listed as `happened before session, not measured`?<br>
	<br>
	
	The profiler module starts measuring things when it recognizes you as an administrator with the profiling turned on.<br>
	This identification happens only when OpenCart loads it's internal session.<br>
	Until then, all the events and queries are recorded, but not measured, to make absolutely zero additional load (because otherwise that load would be added to every visit, since the module doesn't know who the visitor is yet).<br>
	Usually this small number of events and queries can be neglected and left unmeasured, but the profiler has a special workaround, which allows measuring everything without exceptions, with the help of a special cookie.<br>
	<br>
	
	<span class=\"%s\">
		In order to make this workaround available on this website, you need to define `NEKTO_PROFILER_COOKIE_NAME` and `NEKTO_PROFILER_COOKIE_VALUE` constants in `/config.php` (not in `/admin/config.php`).<br>
		This won't turn the limitless profiling on by itself, but will make it possible.<br>
		<br>
		
		Here are some safe randomly generated values to use there:<br>
		```<br>
		define(\"NEKTO_PROFILER_COOKIE_NAME\", \"%s\");<br>
		define(\"NEKTO_PROFILER_COOKIE_VALUE\", \"%s\");<br>
		```<br>
		<br>
		
		Refresh the page, once you have those constants in you config file.
	</span>
	
	<span class=\"profiler-text %s\">
		This website already has `NEKTO_PROFILER_COOKIE_NAME` and `NEKTO_PROFILER_COOKIE_VALUE` constants defined.
		<br>
		<span class=\"profiler-cookie-setter\">Click here to set the `profile everything` cookie in this browser</span>.
		<br>
		<span class=\"profiler-cookie-is-set profiler-no-see\"><strong>Cookie has been set. Refresh the page for it to work.</strong></span>
	</span>
	
	<span class=\"profiler-text %s\">
		This website already has `NEKTO_PROFILER_COOKIE_NAME` and `NEKTO_PROFILER_COOKIE_VALUE` constants defined, and the `profile everything` cookie is currently set in this browser.
		<br>
		<span class=\"profiler-cookie-unsetter\">Click here to remove the `profile everything` cookie</span>.
		<br>
		<span class=\"profiler-cookie-is-unset profiler-no-see\"><strong>Cookie is removed.</strong></span>
	</span>
";

$_["manual_ttfb"] = "`TTFB` is used as \"the event happened on this millisecond of the TTFB\"";

$_["manual_code_seq"] = "
	`Code Seq` contains steps/points of measurement, triggered on the current page.<br>
	All controllers are measured out of the box (starts and ends). It allows seeing the overall picture about the core and all modules on any project immediately after installing the module, but it's only the general information.<br>
	You are expected to add you own points for the best use of the module. Use the following code in the places you need measured:<br>
	`\$this->registry->nektoFunctionProfiler();` (without arguments)<br>
	or<br>
	`\$this->registry->nektoFunctionProfiler(\"foreach results, product id {\$result[\"id\"]}\");` (with any text; the text will be displayed in the `Step` column)<br>
	<br>
	
	`Models called` after some steps is the full list of models' functions, which were called between the measurement points (the number before `x` is the number of times the function was called).<br>
	<br>
	
	`SQL: {n} request(s)...` is the number and duration of all database queries called between the measurement points.<br>
	This list can be unrolled, and the index number of every request there is the same as in `SQL Seq`.
";

$_["manual_sql_seq"] = "All SQL queries of the current page, in order of execution";

$_["manual_sql_time"] = "All SQL queries of the current page, from the slowest to the fastest";

$_["manual_same_sql"] = "Exactly the same SQL queries, run on the current page multiple times";

$_["manual_similar_sql"] = "Similar, but not exactly the same SQL queries of the current page: called by the same line of code in the same loop (the same query with different WHERE parameters)";

//