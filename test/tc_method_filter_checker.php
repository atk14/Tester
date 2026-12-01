<?php
class TcMethodFilterChecker extends TcBase {

	var $log_file;

	function _setUp(){
		$this->log_file = __DIR__ . "/tmp/method_filter_executed.log";
		@unlink($this->log_file);
	}

	function _tearDown(){
		@unlink($this->log_file);
	}

	function _executed_methods(){
		$executed = explode("\n",trim(file_get_contents($this->log_file)));
		sort($executed);
		return $executed;
	}

	function test_single_method(){
		$run_unit_tests = $_SERVER["argv"][0];
		$target = escapeshellarg("tc_method_filter_target.php::test_b");
		exec("$run_unit_tests $target",$output,$result_code);
		$this->assertEquals(0,$result_code);
		$this->assertEquals(["test_b"],$this->_executed_methods());
	}

	function test_multiple_methods(){
		$run_unit_tests = $_SERVER["argv"][0];
		$target = escapeshellarg("tc_method_filter_target.php::test_a,test_c");
		exec("$run_unit_tests $target",$output,$result_code);
		$this->assertEquals(0,$result_code);
		$this->assertEquals(["test_a","test_c"],$this->_executed_methods());
	}

	function test_combined_with_other_files(){
		$run_unit_tests = $_SERVER["argv"][0];
		$target = escapeshellarg("tc_method_filter_target.php::test_a");
		$other = escapeshellarg("tc_successful_test.php");
		exec("$run_unit_tests $target $other",$output,$result_code);
		$this->assertEquals(0,$result_code);
		$this->assertEquals(["test_a"],$this->_executed_methods());
	}

	function test_directory(){
		$run_unit_tests = $_SERVER["argv"][0];
		$target = escapeshellarg("../test/tc_method_filter_target.php::test_c");
		exec("$run_unit_tests $target",$output,$result_code);
		$this->assertEquals(0,$result_code);
		$this->assertEquals(["test_c"],$this->_executed_methods());
	}
}
