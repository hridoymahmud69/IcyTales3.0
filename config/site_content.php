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
|   type        text | textarea | email | url | number | money | boolean | image | coupon | repeater
|   label       admin form label
|   default     value used until the admin saves one
|   config      instead of default: read the default from this config key (e.g. shop.per_page)
|   rules       validation rules replacing the type's own (SettingsRequest)
|   help        optional hint under the field
|   placeholder optional input placeholder
|   fields      repeater only: [key => [type, label, placeholder?]] for each row
|   max         repeater only: most rows allowed
|
| Groups marked 'shared' => true are sent to every page as the `site` prop, so
| never put anything private in them. Admins never store HTML: values render as text.
|
*/

return [

    'groups' => [

        'general' => [
            'label' => 'General',
            'description' => 'Shop name, logos and the footer copyright line.',
            'shared' => true,
            'fields' => [
                'shop_name' => [
                    'type' => 'text',
                    'label' => 'Shop name',
                    'default' => 'IcyTales',
                    'rules' => ['required', 'string', 'max:60'],
                    'help' => 'Used in the logo wordmark, browser tabs and as the sender name of every email.',
                ],
                'copyright' => [
                    'type' => 'text',
                    'label' => 'Copyright line',
                    'default' => 'Copyright © :year BlackRise Themes Inc All rights reserved.',
                    'rules' => ['nullable', 'string', 'max:200'],
                    'help' => ':year is replaced with the current year.',
                ],
                'logo' => [
                    'type' => 'image',
                    'label' => 'Header logo',
                    'default' => null,
                    'help' => 'Optional. Replaces the cone and wordmark in the header. PNG or WEBP with a transparent background, about 70px tall.',
                ],
                'footer_logo' => [
                    'type' => 'image',
                    'label' => 'Footer logo',
                    'default' => null,
                    'help' => 'Optional. Shown on the purple footer; falls back to the header logo.',
                ],
                'favicon' => [
                    'type' => 'image',
                    'label' => 'Favicon',
                    'default' => null,
                    'rules' => ['nullable', 'file', 'mimes:png,ico', 'max:512'],
                    'help' => 'Optional. Square PNG or ICO, up to 512 KB.',
                ],
            ],
        ],

        'contact' => [
            'label' => 'Contact',
            'description' => 'Shown in the footer and on the Contact page. The footer shows the first phone and email.',
            'shared' => true,
            'fields' => [
                'address' => [
                    'type' => 'textarea',
                    'label' => 'Address',
                    'default' => '121 King Street, Melbourne Victoria 3000 Australia',
                    'rules' => ['required', 'string', 'max:300'],
                ],
                'phones' => [
                    'type' => 'repeater',
                    'label' => 'Phone numbers',
                    'max' => 5,
                    'fields' => [
                        'number' => ['type' => 'text', 'label' => 'Number', 'placeholder' => '+61 3 8376 6284'],
                    ],
                    'default' => [['number' => '+61 3 8376 6284'], ['number' => '+800 2345 6789']],
                ],
                'phone_note' => [
                    'type' => 'text',
                    'label' => 'Text under the footer phone number',
                    'default' => 'Got Questions? Call us 24/7',
                    'rules' => ['nullable', 'string', 'max:80'],
                ],
                'emails' => [
                    'type' => 'repeater',
                    'label' => 'Email addresses',
                    'max' => 5,
                    'fields' => [
                        'address' => ['type' => 'email', 'label' => 'Email', 'placeholder' => 'hello@example.com'],
                    ],
                    'default' => [['address' => 'info@icedelights.com'], ['address' => 'icedelights@gmail.com']],
                ],
                'opening_hours' => [
                    'type' => 'textarea',
                    'label' => 'Opening hours',
                    'default' => '',
                    'rules' => ['nullable', 'string', 'max:300'],
                    'help' => 'Optional. When filled in, the Contact page shows an extra card. One line per day or range.',
                ],
                'map_query' => [
                    'type' => 'text',
                    'label' => 'Map location',
                    'default' => '121 King Street, Melbourne VIC 3000, Australia',
                    'rules' => ['nullable', 'string', 'max:200'],
                    'help' => 'Address or place name the Contact page map points at. Empty hides the map.',
                ],
            ],
        ],

        'social' => [
            'label' => 'Social links',
            'description' => 'Full profile URLs. Empty links are hidden everywhere (footer, Coming Soon page, Instagram section).',
            'shared' => true,
            'fields' => [
                'facebook' => ['type' => 'url', 'label' => 'Facebook', 'default' => '', 'placeholder' => 'https://facebook.com/…'],
                'x' => ['type' => 'url', 'label' => 'X (Twitter)', 'default' => '', 'placeholder' => 'https://x.com/…'],
                'instagram' => ['type' => 'url', 'label' => 'Instagram', 'default' => '', 'placeholder' => 'https://instagram.com/…'],
                'linkedin' => ['type' => 'url', 'label' => 'LinkedIn', 'default' => '', 'placeholder' => 'https://linkedin.com/company/…'],
                'pinterest' => ['type' => 'url', 'label' => 'Pinterest', 'default' => '', 'placeholder' => 'https://pinterest.com/…'],
                'youtube' => ['type' => 'url', 'label' => 'YouTube', 'default' => '', 'placeholder' => 'https://youtube.com/@…'],
            ],
        ],

        'seo' => [
            'label' => 'SEO',
            'description' => 'How the site appears in search results and when links are shared.',
            'shared' => true,
            'fields' => [
                'title_suffix' => [
                    'type' => 'text',
                    'label' => 'Title suffix',
                    'default' => '',
                    'rules' => ['nullable', 'string', 'max:60'],
                    'help' => 'Added after every page title, e.g. "Shop - IcyTales". Empty = the shop name.',
                ],
                'meta_description' => [
                    'type' => 'textarea',
                    'label' => 'Default meta description',
                    'default' => 'IcyTales makes handcrafted ice cream, sundaes and frozen treats with natural ingredients. Order online for delivery.',
                    'rules' => ['nullable', 'string', 'max:300'],
                    'help' => 'Shown under the title in search results. About 150 characters works best.',
                ],
                'og_image' => [
                    'type' => 'image',
                    'label' => 'Share image',
                    'default' => null,
                    'help' => 'Optional. Shown when a link is shared on social media. 1200 × 630 px works best.',
                ],
                'allow_indexing' => [
                    'type' => 'boolean',
                    'label' => 'Allow search engines to index the site',
                    'default' => false,
                    'help' => 'Leave off while the shop is being set up. Admin pages are never indexed.',
                ],
            ],
        ],

        'store' => [
            'label' => 'Store',
            'description' => 'Shipping, shop listing, checkout and the coupons the site advertises.',
            'fields' => [
                'shipping_flat' => [
                    'type' => 'money',
                    'label' => 'Flat shipping fee',
                    'config' => 'shop.shipping_flat',
                    'rules' => ['required', 'numeric', 'min:0', 'max:9999.99'],
                    'help' => 'Added to every order. 0 = free shipping.',
                ],
                'per_page' => [
                    'type' => 'number',
                    'label' => 'Products per shop page',
                    'config' => 'shop.per_page',
                    'rules' => ['required', 'integer', 'min:3', 'max:48'],
                ],
                'default_country' => [
                    'type' => 'text',
                    'label' => 'Default checkout country',
                    'default' => 'Australia',
                    'rules' => ['required', 'string', 'max:100'],
                ],
                'cod_instructions' => [
                    'type' => 'textarea',
                    'label' => 'Cash on delivery note',
                    'default' => 'Pay with cash or card when your order arrives.',
                    'rules' => ['required', 'string', 'max:300'],
                    'help' => 'Shown under "Cash on Delivery" at checkout.',
                ],
                'promo_coupon' => [
                    'type' => 'coupon',
                    'label' => 'Summer Special banner coupon',
                    'config' => 'shop.promo_coupon',
                    'help' => 'Home and Special Offers pages. The banner hides while the coupon cannot be used.',
                ],
                'offer_coupon' => [
                    'type' => 'coupon',
                    'label' => 'FAQ "Limited Time Offer" coupon',
                    'default' => 'VEGAN20',
                    'help' => 'The section hides while the coupon cannot be used.',
                ],
                'newsletter_coupon' => [
                    'type' => 'coupon',
                    'label' => 'Newsletter welcome coupon',
                    'config' => 'shop.newsletter_coupon',
                    'help' => 'Emailed to new subscribers; its amount appears in the newsletter sign-up text. Empty = no welcome code.',
                ],
            ],
        ],

    ],

];
