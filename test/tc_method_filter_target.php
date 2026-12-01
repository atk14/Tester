<?php
class TcMethodFilterTarget extends TcBase {

	function _log($name){
		file_put_contents(__DIR__ . "/tmp/method_filter_executed.log","$name\n",FILE_APPEND);
	}

	function test_a(){
		$this->_log("test_a");
		$this->assertTrue(true);
	}

	function test_b(){
		$this->_log("test_b");
		$this->assertTrue(true);
	}

	function test_c(){
		$this->_log("test_c");
		$this->assertTrue(true);
	}
}
