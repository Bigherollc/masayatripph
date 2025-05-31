<?php

namespace Modules\MailEditor\Support;

class MailEclipseSupport
{
    /**
     * Example: Get allowed environments for MailEclipse.
     *
     * @return array
     */
    public static function allowedEnvironments()
    {
        return config('maileclipse.allowed_environments', ['local']);
    }

    /**
     * Example: Get the MailEclipse view namespace.
     *
     * @return string
     */
    public static function viewNamespace()
    {
        return 'maileclipse';
    }

    // Add more helper methods as needed for your integration.
}
