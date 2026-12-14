<?php namespace PdoPlus;

use Exception;

class CannotAddForeignKeyException extends MyPdoException {

    public function __construct($message, $details, $sql, $code = MyPdo::ER_CANNOT_ADD_FOREIGN, ?Exception $previous = null) {
        $lines = [
            $message,
            "Details: ".(strlen($details) ? $details : "(insufficient privileges)"),
            "SQL: ".(strlen($sql) ? $sql : "(unknown)"),
        ];
        parent::__construct(implode("\n",$lines), $code, $previous);
    }
}