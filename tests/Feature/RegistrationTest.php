<?php

namespace Tests\Feature;

use Modules\User\Models\User;
use Modules\User\Tests\UserBase;

class RegistrationTest extends UserBase
{
    public function test_registration_empty_body_422()
    {
        $this->postJson('/api/v1/new/new_user')
            ->assertStatus(422);
    }

    public function test_registration_account_in_body_422()
    {
        $this->postJson('/api/v1/new/new_user', [
            'account' => '0xE58A40245445e86d8F523fE33D5398945757F7F7',
        ])
            ->assertStatus(422);
    }

    public function test_registration_account_and_parent_in_body_200()
    {
        $this->postJson('/api/v1/new/new_user', [
            'account' => '0xE58A40245445e86d8F523fE33D5398945757F7F7',
            'parent' => '0xd93b6c6817267f34b67ea21bb3a52a4b19060849',
        ])
            ->assertStatus(201);
    }

    public function test_registration_account_duplicate_422()
    {
        User::create([
            'name' => 'Test_name',
            'account' => '0xE58A40245445e86d8F523fE33D5398945757F7F7',
            'parent' => '0xd93b6c6817267f34b67ea21bb3a52a4b19060849',
        ]);

        $this->postJson('/api/v1/new/new_user', [
            'account' => '0xE58A40245445e86d8F523fE33D5398945757F7F7',
            'parent' => '0xd93b6c6817267f34b67ea21bb3a52a4b19060849',
        ])
            ->assertStatus(422);
    }
}
