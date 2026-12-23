<?php

namespace TodoPago\Exception\Data;

class EmptyFieldUserException extends EmptyFieldException {
	
    public function __construct($field = "Data\\User::user", $code = 0, ?\Throwable $previous = null) {
		parent::__construct($field, $code, $previous);
    }
	
}