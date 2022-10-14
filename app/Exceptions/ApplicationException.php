<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

class ApplicationException extends Exception
{
    const DEFAULT_HELP_MESSAGE =  "Contact the admin team to help";
    /**
     * @var int
     */
    protected int $status;
    /**
     * @var string
     */
    protected string $techError;
    /**
     * @var string
     */
    protected string $help;

    /**
     * @param string $message
     * @param int $code
     * @param string $techError
     * @param string $help
     * @param Throwable|null $previous
     */
    public function __construct(
        string $message = "",
        int $code = 0,
        string $techError = "",
        string $help = self::DEFAULT_HELP_MESSAGE,
        ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->techError = $techError;
        $this->help = $help;
    }


    public function render(Request $request): Response
    {
        $status = $this->code;
        $error = $this->getMessage();
        $techError = $this->techError;
        $help = $this->help;

        return response(["message" => $error, "techMessage" => $techError, "help" => $help], $status);
    }
}

