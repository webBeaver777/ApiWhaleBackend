<?php

namespace Modules\ChangeWallet\Support\Helpers;

use App\Http\Connectors\AMLBotConnector;
use App\Http\Requests\AMLBot\FormRequest;
use Illuminate\Validation\ValidationException;

class AMLBotHelper
{
    private static $user;

    public static $pendingStatus = 'pending';

    public static $completedStatus = 'completed';

    /**
     * @throws ValidationException
     */
    public static function formRequest($user, $newMode)
    {
        self::$user = $user;

        if (self::$user === null) {
            throw ValidationException::withMessages([
                'message' => 'User not accepted',
            ]);
        }

        // generate new form url if completed or get previous
        [$formUrl, $mode, $verification] = self::canCreateVerification($newMode)
                ? self::createVerification($newMode)
                : self::getVerification();

        return (object) [
            'url' => $formUrl,
            'mode' => $mode,
            'verification' => $verification,
        ];
    }

    private static function createVerification(string $mode): array
    {
        $formUrl = null;
        $verification = null;

        $response = (new AMLBotConnector)->send(new FormRequest($mode));

        if ($response->status() === 200) {
            // store data in DB
            if (
                self::$user->verification !== null
                && self::$user->verification->status !== self::$completedStatus
                && self::$user->verification->mode !== $mode
            ) {
                $verification = self::$user->verification;
                $verification->mode = $mode;
                $verification->form_token = $response->object()->form_token;
                $verification->verification_id = $response->object()->verification_id;
                $verification->save();
            } else {
                $verification = self::$user->verifications()->create([
                    'user_id' => self::$user->id,
                    'verification_id' => $response->object()->verification_id,
                    'form_token' => $response->object()->form_token,
                    'mode' => $mode,
                ]);
            }

            $formUrl = self::getFormUrl($response->object()->form_token);
        }

        return [
            $formUrl,
            $mode,
            $verification,
        ];
    }

    private static function getVerification(): array
    {
        $verification = self::$user->verification;
        $formUrl = self::getFormUrl($verification->form_token);
        $mode = $verification->mode;

        return [
            $formUrl,
            $mode,
            $verification,
        ];
    }

    private static function canCreateVerification($mode): bool
    {
        return
            empty(self::$user->verification)
            || self::$user->verification->status === self::$completedStatus
            || self::$user->verification->mode !== $mode;
    }

    private static function getFormUrl($form_token)
    {
        return sprintf('https://kyc-forms.amlbot.com/%s', $form_token);
    }
}
