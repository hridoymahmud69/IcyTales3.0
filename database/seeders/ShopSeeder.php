<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    /**
     * Seed the storefront catalogue with the content from the IcyTales design.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Sundaes', 'image' => 'category-1.jpg'],
            ['name' => 'Ice Cream Cones', 'image' => 'category-2.jpg'],
            ['name' => 'Milkshakes', 'image' => 'category-3.jpg'],
            ['name' => 'Seasonal Flavors', 'image' => 'category-4.jpg'],
        ];

        $categoryIds = [];
        foreach ($categories as $index => $category) {
            $categoryIds[$category['name']] = Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'image' => '/assets/frontend/common/'.$category['image'],
                    'sort_order' => $index,
                ],
            )->id;
        }

        $products = [
            // Our Classic Favorites
            ['Chocolate Brownie Sundae', 'Rich chocolate ice cream with chunks of brownie.', 5.49, 'product-4.png', '#F7F2F7', 'Sundaes', true, false],
            ['Strawberry Shortcake', 'Strawberry ice cream layered with shortcake', 5.29, 'product-1.png', '#FFEEEE', 'Seasonal Flavors', true, false],
            ['Mint Chocolate Chip Cone', 'Refreshing mint ice cream with chocolate chips.', 3.99, 'product-2.png', '#F6F9E1', 'Ice Cream Cones', true, false],
            ['Classic Vanilla Ice Cream', 'Creamy vanilla ice cream topped with cherry.', 4.99, 'product-3.png', '#FFFAF4', 'Ice Cream Cones', true, false],
            // Our Best Sellers
            ['Chocolate Chip Cookie Cone', 'Chocolate chip cookie dough ice cream in a cone.', 4.49, 'product-5.png', '#FFF3EA', 'Ice Cream Cones', false, true],
            ['Rocky Road Sundae', 'Marshmallow and nutty rocky road ice cream', 5.69, 'product-6.png', '#F8EBE4', 'Sundaes', false, true],
            ['Peach Melba Sundae', 'Peach ice cream topped with raspberry sauce', 5.39, 'product-7.png', '#FFEFD8', 'Sundaes', false, true],
            ['Strawberry Sundae', 'Strawberry ice cream with fresh strawberries', 5.99, 'product-8.png', '#FFEFF0', 'Sundaes', false, true],
        ];

        // Colour swatches shown on the Single Product design (every product offers the same four).
        $colors = [
            ['name' => 'Red', 'hex' => '#C62A2A'],
            ['name' => 'Cream', 'hex' => '#E8CFA9'],
            ['name' => 'Mint', 'hex' => '#B8E6A3'],
            ['name' => 'Chocolate', 'hex' => '#9C5B2E'],
        ];

        // Special Offers: "was" price and the corner ribbon percentage, as given in the design.
        $offers = [
            'Strawberry Sundae' => [12.99, 28],
            'Chocolate Chip Cookie Cone' => [13.99, 22],
            'Rocky Road Sundae' => [14.99, 20],
            'Peach Melba Sundae' => [15.99, 16],
            // Second slider page (not in the design): "was" price = price / (1 - discount).
            'Classic Vanilla Ice Cream' => [5.87, 15],
            'Chocolate Brownie Sundae' => [6.24, 12],
            'Strawberry Shortcake' => [5.88, 10],
            'Mint Chocolate Chip Cone' => [4.43, 10],
        ];

        // Shared long-form copy for the product page "Description" tab.
        $story = 'Every scoop is churned in small batches in our Melbourne kitchen using fresh local milk, '
            .'real cream and fruit picked at its peak. No artificial colours, no shortcuts: just honest '
            .'ingredients, slow-churned until silky smooth and served the way ice cream should be.';

        foreach ($products as $index => [$name, $short, $price, $image, $color, $category, $featured, $bestSeller]) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categoryIds[$category],
                    'name' => $name,
                    'short_description' => $short,
                    'description' => $short."\n\n".$story,
                    'price' => $price,
                    'compare_at_price' => $offers[$name][0] ?? null,
                    'discount_percent' => $offers[$name][1] ?? null,
                    'image' => '/assets/frontend/common/'.$image,
                    'card_color' => $color,
                    'colors' => $colors,
                    'sizes' => ['L', 'M', 'S'],
                    // Starting rating: shown until the product has approved reviews.
                    'initial_rating' => 4.9,
                    'is_featured' => $featured,
                    'is_best_seller' => $bestSeller,
                    'sort_order' => $index,
                ],
            );
            $product->refreshRating();
        }
    }
}
