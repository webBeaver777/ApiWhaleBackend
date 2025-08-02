<?php

namespace Modules\ChangeWallet\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\ChangeWallet\Http\Requests\CreateChangeWalletAppealMessageRequest;
use Modules\ChangeWallet\Models\ChangeWalletAppeal;

class ChangeWalletAppealMessageService
{
    public function __construct() {}

    public function storeMessage(
        CreateChangeWalletAppealMessageRequest $request,
        ChangeWalletAppeal $changeWalletAppeal,
    ): Model {

        $message = $changeWalletAppeal->messages()->create([
            'message' => $request->message,
            'user_id' => auth()->id(),
            'is_read' => true,
        ]);

        if ($files = $request->files->get('files')) {
            $attachments = [];
            foreach ($files as $file) {
                $hash = Str::random(32);

                $dir = 'change_wallet_appeal_files_tmp';

                $date = now()->format('Y-m');
                $path = sprintf('%s/%s', $dir, $date);
                $filename = sprintf('%s.%s', $hash, $file->getClientOriginalExtension());

                Storage::disk('do')->putFileAs(
                    $path,
                    $file,
                    $filename,
                );

                $attachments[] = [
                    'file' => sprintf('%s/%s', $path, $filename),
                ];
            }
            $message->attachments()->createMany($attachments);
        }

        return $message;
    }
}
