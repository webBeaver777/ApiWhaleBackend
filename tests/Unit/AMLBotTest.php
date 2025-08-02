<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\ChangeWallet\Support\Helpers\AMLBotHelper;
use Modules\User\Models\User;
use Modules\User\Models\UserVerification;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class AMLBotTest extends TestCase
{
    use DatabaseTruncation;

    private string $applicant_id = 'e18c9a3d003bd24884288897a8a5c98c9ff1';

    private string $mode = 'global';

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    public function test_form_url_user_not_accepted(): void
    {
        try {
            AMLBotHelper::formRequest(auth()->user(), $this->mode);
        } catch (\Exception $e) {
            $this->assertEquals(422, $e->status);
        }
    }

    public function test_form_url_create_first(): void
    {
        $this->seed(UserSeeder::class);

        auth()->login(User::find(400));

        $request = AMLBotHelper::formRequest(auth()->user(), $this->mode);
        $verification = $request->verification;

        $this->assertInstanceOf(UserVerification::class, $verification);
    }

    public function test_form_url_return_first(): void
    {
        $this->seed(UserSeeder::class);

        auth()->login(User::find(400));

        $request1 = AMLBotHelper::formRequest(auth()->user(), $this->mode);
        $form_url1 = $request1->url;
        $verification1 = $request1->verification;

        $request2 = AMLBotHelper::formRequest(auth()->user(), $this->mode);
        $form_url2 = $request2->url;
        $verification2 = $request2->verification;

        $this->assertTrue($verification1->is($verification2));
        $this->assertEquals($form_url1, $form_url2);
    }

    public function test_form_url_create_second(): void
    {
        $this->seed(UserSeeder::class);

        auth()->login(User::find(400));

        $request1 = AMLBotHelper::formRequest(auth()->user(), $this->mode);
        $form_url1 = $request1->url;
        $verification1 = $request1->verification;
        $verification1->status = 'completed';
        $verification1->save();

        $request2 = AMLBotHelper::formRequest(auth()->user(), $this->mode);
        $form_url2 = $request2->url;
        $verification2 = $request2->verification;

        $this->assertFalse($verification1->is($verification2));
        $this->assertNotEquals($form_url1, $form_url2);
    }

    public function test_amlbot_callback(): void
    {
        $this->seed(UserSeeder::class);

        auth()->login(User::find(400));

        $request = AMLBotHelper::formRequest(auth()->user(), $this->mode);
        $verification = $request->verification;

        $verificationStatusChangedJson = $this->verificationStatusChangedJson(
            $verification
        );

        $this
            ->post('/api/v1/aml-callback', $verificationStatusChangedJson);

        $verification = $verification->refresh();

        $this->assertEquals($verification->status, AMLBotHelper::$pendingStatus);

        $this
            ->post('/api/v1/aml-callback', $this->verificationCompletedJson($verification));

        $verification = $verification->refresh();

        $this->assertEquals($verification->status, AMLBotHelper::$completedStatus);
        $this->assertEquals($verification->verified, 1);
        $this->assertEquals($verification->applicant_id, $this->applicant_id);
    }

    public function verificationStatusChangedJson($verification): array
    {
        return [
            'type' => 'VERIFICATION_STATUS_CHANGED',
            'verification_status' => 'pending',
            'applicant_id' => $this->applicant_id,
            'external_applicant_id' => null,
            'form_id' => '7e98cfd5067b4243022ac297996872ca44e4',
            'form_token' => $verification->form_token,
            'verification_id' => $verification->verification_id,
            'verification_attempts_left' => 2,
            'request_id' => '8963c4d30b15924c212912a77f6adce355c3',
        ];
    }

    public function verificationCompletedJson($verification): array
    {
        return [
            'type' => 'VERIFICATION_COMPLETED',
            'request_id' => '5a086032094a624ea5288597e47c42d26634',
            'verification_id' => $verification->verification_id,
            'applicant_id' => $this->applicant_id,
            'form_id' => '7e98cfd5067b4243022ac297996872ca44e4',
            'form_token' => $verification->form_token,
            'status' => 'completed',
            'verified' => true,
        ];
    }
}
