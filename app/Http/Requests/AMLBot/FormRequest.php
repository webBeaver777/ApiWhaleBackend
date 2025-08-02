<?php

declare(strict_types=1);

namespace App\Http\Requests\AMLBot;

use Exception;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class FormRequest extends Request
{
    private $mode;

    public function __construct($mode)
    {
        $this->mode = $mode;
    }

    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::POST;

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        if ($this->mode === 'aadkhar') {
            $form_id = env('AML_AADKHAR_FORM_ID');
        } elseif ($this->mode === 'global') {
            $form_id = env('AML_API_FORM_ID');
        }

        if (empty($form_id)) {
            throw new Exception('AML form_id not defined');
        }

        return sprintf('/forms/%s/urls', $form_id);
    }
}
