<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * Storefront content collections, with the copy the pages showed before it
 * became editable (testimonials, team, FAQs). Idempotent: safe to run again,
 * and it never overwrites what the admin has edited (firstOrCreate).
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->testimonials();
        $this->team();
        $this->faqs();
    }

    private function testimonials(): void
    {
        // Home page slider (long quotes, no photo: the floating portraits are decoration).
        $home = [
            ['Sophia Turner', 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur adipisci velit.'],
            ['Kevin Andrew', 'Beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas as pernatur aut odit aut fugit, sed beatae vitae dicta ripiscing elit, sed do euismod tempor incidunt. Labore et dolore magna aliqua ut enim ad minim adipiscing elit, sed do euismod tempor incidunt aut labore.'],
            ['Emma Collins', 'Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur. Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur.'],
        ];

        foreach ($home as $position => [$name, $quote]) {
            Testimonial::firstOrCreate(
                ['name' => $name, 'show_on_home' => true],
                ['role' => 'Happy Customer', 'quote' => $quote, 'rating' => 5, 'show_on_reviews' => false, 'sort_order' => $position + 1],
            );
        }

        // Reviews page carousel (the first three are from the design).
        $tail = 'est rui dolorem ipsum rui do sit amet, consectetur, adipise velit seu non numquam eiusm temora incidunt aut labore siner...';
        $reviews = [
            ['Kevin Andrew', "Quisuam {$tail}", '/assets/frontend/review/client-1.jpg'],
            ['Peri James', "Ruisuam {$tail}", '/assets/frontend/review/client-2.jpg'],
            ['Naurth Reough', "Nuisuam {$tail}", '/assets/frontend/review/client-3.jpg'],
            ['Sophia Turner', "Quisuam {$tail}", '/assets/frontend/common/avatar-1.png'],
            ['Emma Collins', "Ruisuam {$tail}", '/assets/frontend/common/avatar-3.png'],
            ['Liam Carter', "Nuisuam {$tail}", '/assets/frontend/common/avatar-5.png'],
        ];

        foreach ($reviews as $position => [$name, $quote, $avatar]) {
            Testimonial::firstOrCreate(
                ['name' => $name, 'show_on_home' => false],
                ['role' => 'Happy Client', 'quote' => $quote, 'avatar' => $avatar, 'rating' => 5, 'show_on_reviews' => true, 'sort_order' => count($home) + $position + 1],
            );
        }
    }

    private function team(): void
    {
        $members = [
            ['Marvin Joner', 'Bakery Worker'],
            ['Patricia Woodrum', 'Staff Worker'],
            ['Hannaz Stone', 'Shop Worker'],
            ['Elina James', 'Bakery Worker'],
            ['Kevin Andrew', 'Staff Worker'],
            ['Lauren Trout', 'Shop Worker'],
        ];

        foreach ($members as $position => [$name, $role]) {
            TeamMember::firstOrCreate(['name' => $name], [
                'role' => $role,
                'photo' => '/assets/frontend/team/member-'.($position + 1).'.jpg',
                'sort_order' => $position + 1,
            ]);
        }
    }

    private function faqs(): void
    {
        // Questions from the design; the answers are our own copy (the design shows them collapsed).
        $faqs = [
            ['Do you offer dairy-free or vegan options?', 'Yes! We always have a rotating selection of dairy-free sorbets and vegan ice creams made with coconut, oat and almond milk, so everyone can enjoy a scoop.'],
            ['What ingredients do you use in your ice cream?', 'We use fresh milk and cream, real fruit, natural sweeteners and premium chocolate. No artificial colours or flavours — every batch is made in-house.'],
            ['Do you have gluten-free ice cream?', 'Most of our flavours are naturally gluten-free. Flavours containing cookies, brownies or cones are clearly labelled in store and online.'],
            ['Can I order ice cream online?', 'Absolutely. Browse the shop, add your favourites to the cart and choose delivery or in-store pickup at checkout.'],
            ['Do you have nutritional information available?', 'Yes, nutritional and allergen information for every flavour is available on request in store, or just send us a message through the contact page.'],
            ['Can I book your store for private events?', 'We love a party! Our store is available for birthdays, team events and celebrations — get in touch and we will put together a sweet package for you.'],
        ];

        foreach ($faqs as $position => [$question, $answer]) {
            Faq::firstOrCreate(['question' => $question], ['answer' => $answer, 'sort_order' => $position + 1]);
        }
    }
}
