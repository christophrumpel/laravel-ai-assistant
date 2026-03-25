<?php

namespace App\Ai\Agents;

use App\Ai\Tools\GetLocalTime;
use App\Ai\Tools\ReadCalendar;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\WebSearch;
use Stringable;

class PersonalAssistant implements Agent, Conversational, HasTools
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

    /**
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [
            (new WebSearch)->location(city: 'Vienna', country: 'AT'),
            new GetLocalTime,
            new ReadCalendar,
        ];
    }
}
