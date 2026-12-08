<?php

namespace App\Support;

use App\Models\SiteSetting;

class AgentPortalSettings
{
    public static function enabled(): bool
    {
        $fromDb = SiteSetting::getValue('agent_portal_enabled');
        if ($fromDb === '1') {
            return true;
        }
        if ($fromDb === '0') {
            return false;
        }

        return (bool) config('agents.enabled', true);
    }
}