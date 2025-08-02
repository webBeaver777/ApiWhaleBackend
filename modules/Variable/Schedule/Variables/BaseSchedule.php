<?php

declare(strict_types=1);

namespace Modules\Variable\Schedule\Variables;

use Illuminate\Support\Facades\Log;
use Modules\Variable\Models\Variable;

class BaseSchedule
{
    private Variable $model;

    protected string $key;

    protected $value;

    public function __invoke()
    {
        foreach (Variable::all() as $variable) {
            if (method_exists(get_class($this), $variable->key)) {
                $this->key = $variable->key;
                $this->model = $variable;

                $this->{$variable->key}();
            }
        }
    }

    /**
     * update in DB
     */
    protected function update(): void
    {
        $this->model->value = $this->value;
        $this->model->save();

        $this->logging();
    }

    /**
     * logging
     */
    private function logging(): void
    {
        Log::channel('variables')->info('Variables updated!', [
            $this->key => $this->value,
        ]);
    }
}
