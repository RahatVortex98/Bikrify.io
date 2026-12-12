<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Safe to run repeatedly: posts are matched by slug, and existing values are never overwritten.
 * New posts are published; posts that already exist keep their publication state.
 * Bodies live in database/seeders/blog/{slug}.md.
 */
class BlogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach ($this->posts() as [$slug, $daysAgo, $title, $excerpt, $meta, $categoryName, $cover, $focus, $secondary, $tags]) {
                $category = Category::firstOrCreate(['slug' => Str::slug($categoryName)], ['name' => $categoryName]);
                $extras = [
                    'category_id' => $category->id,
                    'focus_keyword' => $focus,
                    'secondary_keywords' => $secondary,
                    'image' => "images/blog/{$cover}.svg",
                ];

                $post = Post::firstOrCreate(['slug' => $slug], $extras + [
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'meta_description' => $meta,
                    'body' => file_get_contents(__DIR__."/blog/{$slug}.md"),
                    'published_at' => now()->subDays($daysAgo),
                    'is_featured' => $slug === 'stop-fake-orders-f-commerce-bangladesh',
                    'author_name' => 'Bikrify',
                ]);

                // Rows created before these columns existed get only their blank fields filled.
                $blanks = array_filter($extras, fn ($value, $key) => $post->getAttribute($key) === null, ARRAY_FILTER_USE_BOTH);

                if ($blanks) {
                    $post->timestamps = false;
                    $post->update($blanks);
                }

                if (! $post->tags()->exists()) {
                    $post->tags()->sync(array_map(
                        fn (string $name) => Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id,
                        $tags
                    ));
                }
            }
        });
    }

    /** slug, days ago, title, excerpt, meta description, category, cover, primary keyword, secondary keywords, tags */
    private function posts(): array
    {
        return [
            ['stop-fake-orders-f-commerce-bangladesh', 2, 'How to Stop Fake Orders in F-commerce Bangladesh',
                'Fake and careless orders cost you the courier charge and your time. Here are practical ways to filter them out before you ship.',
                'Fake orders and returns drain F-commerce profit in Bangladesh. Learn practical ways to filter them out before you ship.',
                'Online selling', 'orders', 'fake orders F-commerce Bangladesh', 'reduce parcel returns, COD fake order', ['F-commerce', 'Cash on Delivery', 'Returns']],
            ['cash-on-delivery-order-confirmation', 5, 'Cash on Delivery Order Confirmation: A Practical Routine',
                'A simple confirmation routine with a message template, call outline, and order statuses for Cash on Delivery sellers.',
                'Confirm Cash on Delivery orders with a message template, a call outline, and clear statuses your team can follow.',
                'Online selling', 'orders', 'COD order confirmation', 'order confirmation message, order status list', ['F-commerce', 'Cash on Delivery', 'Order workflow']],
            ['steadfast-vs-pathao-courier-for-your-shop', 9, 'Steadfast vs Pathao: Which Courier for Your Shop?',
                'Use this checklist of coverage, COD settlement, returns, and integration to pick a courier for your online shop.',
                'Compare Steadfast and Pathao for your online shop: coverage, COD settlement, returns, and integration.',
                'Delivery', 'courier', 'Steadfast vs Pathao', 'courier for online shop, COD settlement', ['Courier', 'Cash on Delivery', 'Returns']],
            ['inventory-records-for-small-shops', 13, 'Inventory Management for Small Shops: Daily Habits',
                'Item lists, stock movements, weekly counts, and reorder levels: a practical stock routine for a small shop.',
                'A practical inventory routine for small shops: item codes, stock movements, weekly counts, and reorder levels.',
                'Inventory and POS', 'inventory', 'inventory management for small shops', 'stock count, reorder level', ['Inventory', 'POS', 'Retail']],
            ['order-management-system-for-facebook-sellers', 18, 'Choosing Order Software: A Facebook Seller Checklist',
                'Which features does a Facebook seller really need, and what should you test before moving beyond Messenger and Excel?',
                'What to check before choosing order software: features, demo tests, switching plan, and costs for Facebook sellers.',
                'Online selling', 'orders', 'order management software checklist', 'Facebook seller software, order tracking', ['F-commerce', 'Order workflow', 'Software buying']],
            ['excel-vs-order-management-software', 24, 'Excel vs Order Management Software: When to Switch',
                'Excel is a good start, but it has limits. See the signs it is time to switch and how to move without stress.',
                'Still tracking orders in Excel? See the signs it is time to switch to order management software, and how to move.',
                'Business systems', 'switching', 'Excel vs order management software', 'order tracking spreadsheet, data migration', ['Order workflow', 'Software buying']],
            ['what-is-erp-simple-guide-bangladesh', 31, 'What Is ERP? A Simple Guide for Bangladeshi Businesses',
                'ERP means one system for orders, stock, accounts, HR, and approvals. Learn what it does and how to start small.',
                'ERP explained in plain words: what it does, who needs it, and how a Bangladeshi business can start small.',
                'Business systems', 'erp', 'what is ERP', 'ERP for small business Bangladesh, ERP modules', ['ERP', 'Software buying']],
        ];
    }
}
