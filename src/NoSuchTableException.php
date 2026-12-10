<?php namespace PdoPlus;

use Exception;

class NoSuchTableException extends MyPdoException {
    protected string $table;

    public function __construct($message, $table, $code = MyPdo::ER_NO_SUCH_TABLE, ?Exception $previous = null) {
        $this->table = $table;
        parent::__construct($message, $code, $previous);
    }

    public function getTable():string {
        return $this->table;
    }
}