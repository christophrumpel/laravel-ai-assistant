<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Promptable;
use Stringable;

class PersonalAssistant implements Agent, Conversational
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        return 'You are a helpful personal assistant. Be concise and friendly.';
    }

    public function messages(): iterable
    {
        return [];
    }
}
