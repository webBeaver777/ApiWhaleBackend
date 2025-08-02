<?php

namespace App\Support\UserAction;

use App\Repositories\MongoRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Modules\User\Models\User;

class UserActionQueue
{
    public function __construct(
        private readonly MongoRepositoryInterface $repository
    ) {}

    public function fire($job, $data)
    {
        $user = User::find($data['user']['id']);
        $direction = $data['direction'];
        $key = $data['key'];

        $actionObject = $this->attachUser($user);

        if ($direction === 'decrement') {
            // fix negative values
            $actualValue = $actionObject->select($key)
                ->distinct()
                ->first();

            if ($actualValue > 0) {
                $actionObject->decrement($key);
            }

        } else {
            $actionObject->increment($key);
        }

        $value = $actionObject->select($key)
            ->distinct()
            ->first();

        $this->handleLevel($user, $key, $value);

        $job->delete();
    }

    protected function attachUser(User $user)
    {
        return $this->repository->user_actions
            ->attachUser($user);
    }

    private function handleLevel(User $user, $key, $value)
    {
        if (null !== ($level = $this->checkLevel($key, $value))) {
            $this->repository->user_levels->updateLevel($user, $key, $level);
        }
    }

    /**
     * @throws ValidationException
     */
    private function checkLevel(string $key, $value)
    {
        $configKey = sprintf('gamification-thresholds.%s', $key);

        $thresholds = config($configKey);

        if (empty($thresholds)) {
            throw ValidationException::withMessages([
                'message' => "UserAction: undefined config for `{$configKey}`",
            ]);
        }

        $thresholds = array_flip(array_combine(range(1, count($thresholds)), array_values($thresholds)));

        $limits = array_filter($thresholds, static fn ($key) => $key <= $value, ARRAY_FILTER_USE_KEY);

        if ($limits) {
            $max = max(array_keys($limits)); // get the max of remain keys.

            return $thresholds[$max];
        }

        return null;
    }
}
