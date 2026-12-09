<?php

/*
|--------------------------------------------------------------------------
| Admin-editable site content
|--------------------------------------------------------------------------
|
| Every group below becomes one form in the admin panel. Values are stored in
| the `settings` table (type "content", group = key below) and merged over the
| defaults here by App\Services\SiteContentService, so an empty database renders
| the site exactly as designed. Defaults must match the current storefront copy.
|
| Field keys:
|   type     text | textarea | image | link | repeater
|   label    admin form label
|   default  value used until the admin saves one
|   rules    extra validation rules (FormRequest adds type-based ones)
|   help     optional hint under the field
|
| Groups marked 'shared' => true are sent to every page as the `site` prop.
|
*/

return [

    'groups' => [

        'general' => [
            'label' => 'General',
            'shared' => true,
            'fields' => [
                'shop_name' => [
                    'type' => 'text',
                    'label' => 'Shop name',
                    'default' => 'IcyTales',
                    'rules' => ['required', 'string', 'max:60'],
                ],
                'copyright' => [
                    'type' => 'text',
                    'label' => 'Copyright line',
                    'default' => 'Copyright © :year BlackRise Themes Inc All rights reserved.',
                    'rules' => ['nullable', 'string', 'max:200'],
                    'help' => ':year is replaced with the current year.',
                ],
            ],
        ],

    ],

];
