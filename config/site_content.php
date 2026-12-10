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

// Shared help texts and the per-page meta description field (page sections).
$headingHelp = 'Wrap the pink words in *stars*; a new line is a line break.';
$paragraphHelp = 'Leave an empty line between paragraphs.';
$metaDescription = [
    'type' => 'textarea',
    'label' => 'Meta description',
    'default' => null,
    'rules' => ['nullable', 'string', 'max:300'],
    'help' => 'Shown in search results for this page. Empty = the default from Site settings > SEO.',
];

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
                'cod_enabled' => [
                    'type' => 'boolean',
                    'label' => 'Offer cash on delivery',
                    'default' => true,
                    'help' => 'If no other payment method is available, cash on delivery is offered anyway.',
                ],
                'cod_instructions' => [
                    'type' => 'textarea',
                    'label' => 'Cash on delivery note',
                    'default' => 'Pay with cash or card when your order arrives.',
                    'rules' => ['required', 'string', 'max:300'],
                    'help' => 'Shown under "Cash on Delivery" at checkout.',
                ],
                'online_payment_enabled' => [
                    'type' => 'boolean',
                    'label' => 'Offer online payment (SSLCommerz)',
                    'default' => true,
                    'help' => 'Cards, mobile banking and net banking. Needs SSLCOMMERZ_STORE_ID and SSLCOMMERZ_STORE_PASSWORD in the .env file on the server.',
                ],
                'online_payment_instructions' => [
                    'type' => 'textarea',
                    'label' => 'Online payment note',
                    'default' => 'Pay securely with a card, bKash, Nagad, Rocket or net banking. You will be taken to SSLCommerz to finish your payment.',
                    'rules' => ['required', 'string', 'max:300'],
                    'help' => 'Shown under "Pay Online" at checkout.',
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

        /*
        |----------------------------------------------------------------------
        | Page sections (admin > Content > Pages)
        |----------------------------------------------------------------------
        |
        | page_* groups are sent to their page as the `content` prop; block_*
        | groups are sections repeated on several pages, shared as `site`.
        | Headings: wrap the highlighted words in *stars*; a new line is a line break.
        |
        */

        'page_home' => [
            'label' => 'Home',
            'description' => 'Hero, section headings and the "Relive" block of the home page.',
            'fields' => [
                'hero_eyebrow' => ['type' => 'text', 'label' => 'Hero: small line above the title', 'default' => 'Welcome to The', 'rules' => ['nullable', 'string', 'max:80']],
                'hero_heading' => ['type' => 'textarea', 'label' => 'Hero: title', 'default' => "Discover *Sweet*\nDelights!", 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'hero_text' => ['type' => 'textarea', 'label' => 'Hero: text', 'default' => 'Relish the timeless taste of handcrafted ice cream, made with passion and the finest ingredients.', 'rules' => ['nullable', 'string', 'max:300']],
                'hero_button' => ['type' => 'text', 'label' => 'Hero: button', 'default' => 'Browse Our Classic Flavors', 'rules' => ['required', 'string', 'max:40'], 'help' => 'Links to the shop.'],
                'categories_heading' => ['type' => 'textarea', 'label' => 'Categories: heading', 'default' => 'Explore Our *Categories*', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'categories_subtitle' => ['type' => 'textarea', 'label' => 'Categories: subtitle', 'default' => 'Browse through our different categories to find your favorite ice cream treats.', 'rules' => ['nullable', 'string', 'max:300']],
                'favorites_heading' => ['type' => 'textarea', 'label' => 'Classic favorites: heading', 'default' => 'Our *Classic* Favorites', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'favorites_subtitle' => ['type' => 'textarea', 'label' => 'Classic favorites: subtitle', 'default' => 'Check out our top products that our customers love.', 'rules' => ['nullable', 'string', 'max:300']],
                'relive_heading' => ['type' => 'textarea', 'label' => 'Relive: heading', 'default' => "Relive the Sweet\nMemories of Classic\n*Ice Creams*", 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'relive_text' => ['type' => 'textarea', 'label' => 'Relive: text', 'default' => 'From rich chocolate fudge to creamy vanilla sundaes, discover our menu of classic ice cream creations.', 'rules' => ['nullable', 'string', 'max:300']],
                'relive_button' => ['type' => 'text', 'label' => 'Relive: button', 'default' => 'Explore Our Menu', 'rules' => ['required', 'string', 'max:40'], 'help' => 'Links to the shop.'],
                'best_sellers_heading' => ['type' => 'textarea', 'label' => 'Best sellers: heading', 'default' => 'Our *Best* Sellers', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'best_sellers_subtitle' => ['type' => 'textarea', 'label' => 'Best sellers: subtitle', 'default' => 'Discover the favorites that keep our customers coming back for more.', 'rules' => ['nullable', 'string', 'max:300']],
                'testimonials_heading' => ['type' => 'textarea', 'label' => 'Testimonials: heading', 'default' => "Hear from Our *Happy*\n*Ice Cream* Lovers", 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp.' The quotes are edited under Content > Testimonials.'],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_about' => [
            'label' => 'About Us',
            'description' => 'Journey, mission, statistics and the team carousel heading. Team members are edited under Content > Team.',
            'fields' => [
                'journey_heading' => ['type' => 'textarea', 'label' => 'Journey: heading', 'default' => "Our *Journey* Began\nWith a Simple Dream", 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'journey_text' => ['type' => 'textarea', 'label' => 'Journey: text', 'default' => "Our goal is to make the best ice cream using only the finest, natural ingredients. From rich, creamy classics to adventurous new creations, every flavor is meticulously crafted in-house to ensure the highest quality and freshness.\n\nWe take pride in offering a diverse range of options, including dairy-free, vegan, and gluten-free choices, so everyone can find their perfect scoop.", 'rules' => ['nullable', 'string', 'max:2000'], 'help' => $paragraphHelp],
                'journey_button' => ['type' => 'text', 'label' => 'Journey: button', 'default' => 'Read More', 'rules' => ['required', 'string', 'max:40']],
                'journey_link' => ['type' => 'text', 'label' => 'Journey: button link', 'default' => '/team', 'rules' => ['nullable', 'string', 'max:255', 'regex:#^(/(?!/)|https?://)#'], 'help' => 'A page of this site (e.g. /team) or a full https:// address. Empty hides the button.'],
                'mission_heading' => ['type' => 'textarea', 'label' => 'Mission: heading', 'default' => "Our Mission is to\nCreate Moments", 'rules' => ['required', 'string', 'max:120'], 'help' => 'A new line is a line break.'],
                'mission_text' => ['type' => 'textarea', 'label' => 'Mission: text', 'default' => 'We strive to foster a welcoming and joyful environment where customers of all ages can gather, celebrate, and make lasting memories. Our commitment extends beyond serving great ice cream.', 'rules' => ['nullable', 'string', 'max:1000']],
                'mission_button' => ['type' => 'text', 'label' => 'Mission: button', 'default' => 'Read More', 'rules' => ['required', 'string', 'max:40']],
                'mission_link' => ['type' => 'text', 'label' => 'Mission: button link', 'default' => '/reviews', 'rules' => ['nullable', 'string', 'max:255', 'regex:#^(/(?!/)|https?://)#'], 'help' => 'A page of this site (e.g. /team) or a full https:// address. Empty hides the button.'],
                'stats_heading' => ['type' => 'textarea', 'label' => 'Statistics: heading', 'default' => 'Our *Statistics*', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'stats_subtitle' => ['type' => 'textarea', 'label' => 'Statistics: subtitle', 'default' => 'What makes us special through our impressive statistics.', 'rules' => ['nullable', 'string', 'max:300']],
                'stats' => [
                    'type' => 'repeater',
                    'label' => 'Statistics',
                    'max' => 4,
                    'fields' => [
                        'value' => ['type' => 'number', 'label' => 'Number', 'placeholder' => '91'],
                        'suffix' => ['type' => 'text', 'label' => 'After the number', 'placeholder' => '+ or %'],
                        'label' => ['type' => 'text', 'label' => 'Label', 'placeholder' => 'Awards Win'],
                    ],
                    'default' => [
                        ['value' => 91, 'suffix' => '+', 'label' => 'Awards Win'],
                        ['value' => 95, 'suffix' => '%', 'label' => 'Satisfied Clients'],
                        ['value' => 48, 'suffix' => '+', 'label' => 'Years of Experience'],
                        ['value' => 143, 'suffix' => '+', 'label' => 'Employees Working'],
                    ],
                    'help' => 'Up to four. Empty rows are removed; no rows hides the section.',
                ],
                'team_heading' => ['type' => 'textarea', 'label' => 'Team: heading', 'default' => 'Our *Team* Members', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'team_subtitle' => ['type' => 'textarea', 'label' => 'Team: subtitle', 'default' => 'Get to know the friendly faces behind your favorite flavors.', 'rules' => ['nullable', 'string', 'max:300']],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_team' => [
            'label' => 'Our Team',
            'description' => 'Heading of the Our Team page. Team members are edited under Content > Team.',
            'fields' => [
                'heading' => ['type' => 'textarea', 'label' => 'Heading', 'default' => 'Our *Team* Members', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'subtitle' => ['type' => 'textarea', 'label' => 'Subtitle', 'default' => 'Get to know the friendly faces behind your favorite flavors.', 'rules' => ['nullable', 'string', 'max:300']],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_reviews' => [
            'label' => 'Reviews',
            'description' => 'Heading of the Reviews page. The reviews are edited under Content > Testimonials.',
            'fields' => [
                'heading' => ['type' => 'textarea', 'label' => 'Heading', 'default' => "Hear From Our *Gelato*\nEnthusiasts", 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'subtitle' => ['type' => 'textarea', 'label' => 'Subtitle', 'default' => 'Read testimonials from those who have enjoyed our artisan gelato.', 'rules' => ['nullable', 'string', 'max:300']],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_offers' => [
            'label' => 'Special Offers',
            'description' => 'The discount carousel lists products on offer; its heading quotes the biggest discount.',
            'fields' => [
                'discount_subtitle' => ['type' => 'textarea', 'label' => 'Discounts: subtitle', 'default' => 'Discover the favorites that keep our customers coming back for more.', 'rules' => ['nullable', 'string', 'max:300']],
                'empty_text' => ['type' => 'text', 'label' => 'Discounts: text when nothing is on offer', 'default' => 'No offers are running right now — check back soon!', 'rules' => ['required', 'string', 'max:200']],
                'commitments_heading' => ['type' => 'textarea', 'label' => 'Commitments: heading', 'default' => 'Our *Commitments* to You', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'commitments_subtitle' => ['type' => 'textarea', 'label' => 'Commitments: subtitle', 'default' => 'Exceeding expectations with every promise we make.', 'rules' => ['nullable', 'string', 'max:300']],
                'commitments' => [
                    'type' => 'repeater',
                    'label' => 'Commitments',
                    'max' => 4,
                    'fields' => [
                        'title' => ['type' => 'text', 'label' => 'Title', 'placeholder' => 'Free Shipping'],
                        'text' => ['type' => 'textarea', 'label' => 'Text'],
                    ],
                    'default' => [
                        ['title' => 'Free Shipping', 'text' => 'Enjoy the convenience of free shipping on all orders!'],
                        ['title' => 'Unique Packaging', 'text' => 'Experience our commitment to uniqueness with every order.'],
                        ['title' => '100% Money Back', 'text' => 'Rest assured with our money-back guarantee at any time.'],
                        ['title' => 'Fast Delivery', 'text' => 'Experience swift and efficiently reliable delivery with us'],
                    ],
                    'help' => 'Up to four, shown two on each side of the picture; each keeps the icon of its position.',
                ],
                'commitments_image' => ['type' => 'image', 'label' => 'Commitments: centre picture', 'default' => '/assets/frontend/offers/commitment-image.png', 'help' => 'Square PNG with a transparent background. Remove it to bring back the original picture.'],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_faq' => [
            'label' => 'FAQ',
            'description' => 'The questions are edited under Content > FAQs; the offer coupon under Site settings > Store.',
            'fields' => [
                'heading' => ['type' => 'textarea', 'label' => 'Heading', 'default' => 'Frequently Asked *Questions*', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'subtitle' => ['type' => 'textarea', 'label' => 'Subtitle', 'default' => 'Some of the queries you want to know about us.', 'rules' => ['nullable', 'string', 'max:300']],
                'offer_heading' => ['type' => 'textarea', 'label' => 'Limited offer: heading', 'default' => "Limited\nTime Offer!", 'rules' => ['required', 'string', 'max:80'], 'help' => 'A new line is a line break.'],
                'offer_text' => ['type' => 'text', 'label' => 'Limited offer: text', 'default' => 'Get *:badge Off* All Vegan Ice Creams!', 'rules' => ['required', 'string', 'max:120'], 'help' => ':badge is the coupon amount (e.g. 20%). Words in *stars* are highlighted in yellow.'],
                'offer_button' => ['type' => 'text', 'label' => 'Limited offer: button', 'default' => 'Get This Deal', 'rules' => ['required', 'string', 'max:40'], 'help' => 'Links to the shop.'],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_contact' => [
            'label' => 'Contact Us',
            'description' => 'Address, phones, emails and the map are under Site settings > Contact.',
            'fields' => [
                'heading' => ['type' => 'textarea', 'label' => 'Heading', 'default' => 'Get in *Touch* With Us', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'subtitle' => ['type' => 'textarea', 'label' => 'Subtitle', 'default' => 'Reach out and connect with us today for any inquiries or assistance!', 'rules' => ['nullable', 'string', 'max:300']],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_privacy' => [
            'label' => 'Privacy Policy',
            'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading', 'default' => 'Privacy Policy:', 'rules' => ['required', 'string', 'max:120']],
                'intro' => ['type' => 'textarea', 'label' => 'Introduction', 'default' => 'Protecting your privacy is important to us. This Privacy Policy outlines how we collect, use, and disclose personal information when you use our website.', 'rules' => ['nullable', 'string', 'max:2000'], 'help' => $paragraphHelp],
                'sections' => [
                    'type' => 'repeater',
                    'label' => 'Sections',
                    'max' => 20,
                    'fields' => [
                        'heading' => ['type' => 'text', 'label' => 'Heading', 'placeholder' => '1. Information We Collect:'],
                        'body' => ['type' => 'textarea', 'label' => 'Text'],
                    ],
                    'default' => [
                        ['heading' => '1. Information We Collect:', 'body' => 'We collect personal information such as your name, email address, and payment details when you create an account or make a purchase. We also collect usage data such as IP address, browser type, and pages visited.'],
                        ['heading' => '2. How We Use Your Information:', 'body' => 'We use your personal information to provide and improve our services. Your information may also be used for communication purposes, such as sending newsletters or updates.'],
                        ['heading' => '3. Information Sharing:', 'body' => 'We do not sell, trade, or otherwise transfer your personal information to third parties without your consent. We may share your information with trusted third-party service providers who assist us in operating our website.'],
                        ['heading' => '4. Security:', 'body' => 'We implement security measures to protect your personal information against unauthorized access or alteration. However, no method of transmission over the Internet or electronic storage is 100% secure.'],
                        ['heading' => '5. Your Choices:', 'body' => "You have the right to access, update, or delete your personal information at any time. You can opt out of receiving promotional emails by following the instructions provided in the email.\n\nBy using our website, you consent to the terms of this Privacy Policy. If you have any questions or concerns, please contact us."],
                    ],
                    'help' => $paragraphHelp,
                ],
                'outro' => ['type' => 'textarea', 'label' => 'Closing text', 'default' => null, 'rules' => ['nullable', 'string', 'max:2000'], 'help' => 'Optional. '.$paragraphHelp],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_terms' => [
            'label' => 'Terms & Conditions',
            'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading', 'default' => 'Terms and Conditions:', 'rules' => ['required', 'string', 'max:120']],
                'intro' => ['type' => 'textarea', 'label' => 'Introduction', 'default' => 'Welcome to IcyTales! Before accessing or using our website, please read these Terms and Conditions carefully. By accessing or using any part of the site, you agree to be bound by these Terms and Conditions.', 'rules' => ['nullable', 'string', 'max:2000'], 'help' => $paragraphHelp],
                'sections' => [
                    'type' => 'repeater',
                    'label' => 'Sections',
                    'max' => 20,
                    'fields' => [
                        'heading' => ['type' => 'text', 'label' => 'Heading', 'placeholder' => '1. Use of Website:'],
                        'body' => ['type' => 'textarea', 'label' => 'Text'],
                    ],
                    'default' => [
                        ['heading' => '1. Use of Website:', 'body' => 'Your use of our website is subject to these Terms and Conditions. You must be at least 18 years old to use our services.'],
                        ['heading' => '2. User Account:', 'body' => 'You are responsible for maintaining the confidentiality of your account and password. You agree to provide accurate and complete information when creating an account.'],
                        ['heading' => '3. Intellectual Property:', 'body' => 'All content on this website, including text, graphics, logos, and images, is the property of IcyTales and protected by copyright laws. You may not reproduce, distribute, or transmit any content without prior written consent.'],
                        ['heading' => '4. Payment and Billing:', 'body' => 'Payment for our services is required in advance. All fees are non-refundable.'],
                        ['heading' => '5. Termination:', 'body' => 'We reserve the right to suspend or terminate your account at any time for violation of these Terms and Conditions. You have the right to access, update, or delete your personal information at any time. You can opt out of receiving promotional emails by following the instructions provided in the email. If you have any questions or concerns, please contact us.'],
                    ],
                    'help' => $paragraphHelp,
                ],
                'outro' => ['type' => 'textarea', 'label' => 'Closing text', 'default' => 'Please review our full Terms and Conditions for more detailed information.', 'rules' => ['nullable', 'string', 'max:2000'], 'help' => 'Optional. '.$paragraphHelp],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_thank_you' => [
            'label' => 'Thank You',
            'description' => 'Shown after checkout, above the order number.',
            'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading', 'default' => 'Thank You!', 'rules' => ['required', 'string', 'max:80']],
                'text' => ['type' => 'textarea', 'label' => 'Text', 'default' => "We're delighted you've decided to treat yourself to our delectable ice creams. Your order has been received and is now being prepared with care.", 'rules' => ['nullable', 'string', 'max:500']],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_not_found' => [
            'label' => '404 Not Found',
            'description' => 'Shown for any storefront address that does not exist.',
            'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading', 'default' => 'Sorry! The Page Not Found ;(', 'rules' => ['required', 'string', 'max:80']],
                'text' => ['type' => 'textarea', 'label' => 'Text', 'default' => "The page you are looking for may have melted away, moved, or never existed. Let's get you back to something sweet.", 'rules' => ['nullable', 'string', 'max:500']],
                'meta_description' => $metaDescription,
            ],
        ],

        'page_coming_soon' => [
            'label' => 'Coming Soon',
            'description' => 'The sign-up form on this page joins the newsletter.',
            'fields' => [
                'heading' => ['type' => 'text', 'label' => 'Heading', 'default' => 'Coming Soon', 'rules' => ['required', 'string', 'max:80']],
                'text' => ['type' => 'textarea', 'label' => 'Text', 'default' => 'Be the first to know when our new site is live.', 'rules' => ['nullable', 'string', 'max:300']],
                'meta_description' => $metaDescription,
            ],
        ],

        'block_newsletter' => [
            'label' => 'Newsletter sign-up',
            'description' => 'The sign-up section at the bottom of most pages.',
            'shared' => true,
            'fields' => [
                'heading' => ['type' => 'textarea', 'label' => 'Heading', 'default' => "Sign up For *Exclusive Deals*\nand Updates", 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'subtitle_offer' => ['type' => 'textarea', 'label' => 'Subtitle with a welcome coupon', 'default' => 'Get :offer off your next order and stay updated with our latest offers.', 'rules' => ['required', 'string', 'max:300'], 'help' => ':offer is the welcome coupon amount (Site settings > Store).'],
                'subtitle' => ['type' => 'textarea', 'label' => 'Subtitle without a coupon', 'default' => 'Stay updated with our latest flavours and offers.', 'rules' => ['required', 'string', 'max:300']],
            ],
        ],

        'block_instagram' => [
            'label' => 'Instagram',
            'description' => 'The photo strip above the footer. The Instagram link is under Site settings > Social links.',
            'shared' => true,
            'fields' => [
                'heading' => ['type' => 'textarea', 'label' => 'Heading', 'default' => 'Follow Us on *Instagram*', 'rules' => ['required', 'string', 'max:120'], 'help' => $headingHelp],
                'subtitle' => ['type' => 'textarea', 'label' => 'Subtitle', 'default' => 'Join our Instagram community for updates, special deals, and more!', 'rules' => ['nullable', 'string', 'max:300']],
            ],
        ],

        'block_promo' => [
            'label' => 'Summer Special banner',
            'description' => 'Home and Special Offers pages. Its coupon is chosen under Site settings > Store; the banner hides while the coupon cannot be used.',
            'shared' => true,
            'fields' => [
                'heading' => ['type' => 'textarea', 'label' => 'Heading', 'default' => "Summer\nSpecial!", 'rules' => ['required', 'string', 'max:80'], 'help' => 'A new line is a line break.'],
                'text' => ['type' => 'text', 'label' => 'Text', 'default' => 'Get :badge Off Your Whole Summer Order!', 'rules' => ['required', 'string', 'max:120'], 'help' => ':badge is the coupon amount (e.g. 15% or ৳50).'],
                'button' => ['type' => 'text', 'label' => 'Button', 'default' => 'Get This Deal', 'rules' => ['required', 'string', 'max:40']],
            ],
        ],

    ],

];
