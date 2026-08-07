<?php

namespace Database\Seeders\Concerns;

use App\Enums\ContentStatus;
use App\Models\Article;
use App\Models\Company;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;

trait SeedsSiteContent
{
    /**
     * @param  array<int, array<string, mixed>>  $services
     */
    protected function seedServices(string $siteKey, array $services): void
    {
        foreach ($services as $index => $service) {
            Service::query()->updateOrCreate(
                [
                    'site_key' => $siteKey,
                    'slug' => $service['slug'],
                ],
                [
                    'title' => $service['title'],
                    'short_description' => $service['short_description'],
                    'full_description' => $service['full_description'] ?? $service['short_description'],
                    'icon' => $service['icon'] ?? null,
                    'display_order' => $index + 1,
                    'status' => ContentStatus::Published,
                ],
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $faqs
     */
    protected function seedFaqs(string $siteKey, array $faqs): void
    {
        foreach ($faqs as $index => $faq) {
            Faq::query()->updateOrCreate(
                [
                    'site_key' => $siteKey,
                    'question' => $faq['question'],
                ],
                [
                    'answer' => $faq['answer'],
                    'display_order' => $index + 1,
                    'status' => ContentStatus::Published,
                ],
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $testimonials
     */
    protected function seedTestimonials(string $siteKey, array $testimonials): void
    {
        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(
                [
                    'site_key' => $siteKey,
                    'name' => $testimonial['name'],
                    'company' => $testimonial['company'] ?? null,
                ],
                [
                    'position' => $testimonial['position'] ?? null,
                    'review' => $testimonial['review'],
                    'rating' => $testimonial['rating'] ?? 5,
                    'image' => $testimonial['image'] ?? null,
                    'status' => ContentStatus::Published,
                ],
            );
        }
    }

    /**
     * @param  array<string, string|null>  $settings
     */
    protected function seedSettings(string $siteKey, array $settings): void
    {
        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                [
                    'site_key' => $siteKey,
                    'key' => $key,
                ],
                ['value' => $value],
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $pages
     */
    protected function seedPages(string $siteKey, array $pages): void
    {
        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                [
                    'site_key' => $siteKey,
                    'slug' => $page['slug'],
                ],
                [
                    'title' => $page['title'],
                    'content' => $page['content'] ?? null,
                    'meta_title' => $page['meta_title'] ?? $page['title'],
                    'meta_description' => $page['meta_description'] ?? null,
                    'status' => ContentStatus::Published,
                ],
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $articles
     */
    protected function seedArticles(string $siteKey, array $articles): void
    {
        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                [
                    'site_key' => $siteKey,
                    'slug' => $article['slug'],
                ],
                [
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'] ?? null,
                    'content' => $article['content'] ?? null,
                    'image' => $article['image'] ?? null,
                    'category' => $article['category'] ?? null,
                    'meta_title' => $article['meta_title'] ?? $article['title'],
                    'meta_description' => $article['meta_description'] ?? null,
                    'status' => ContentStatus::Published,
                    'is_featured' => (bool) ($article['is_featured'] ?? false),
                    'published_at' => $article['published_at'] ?? now(),
                ],
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $members
     */
    protected function seedTeamMembers(string $siteKey, array $members): void
    {
        foreach ($members as $index => $member) {
            TeamMember::query()->updateOrCreate(
                [
                    'site_key' => $siteKey,
                    'slug' => $member['slug'],
                ],
                [
                    'name' => $member['name'],
                    'position' => $member['position'] ?? null,
                    'bio' => $member['bio'] ?? null,
                    'image' => $member['image'] ?? null,
                    'display_order' => $index + 1,
                    'status' => ContentStatus::Published,
                ],
            );
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $companies
     */
    protected function seedCompanies(string $siteKey, array $companies): void
    {
        foreach ($companies as $index => $company) {
            Company::query()->updateOrCreate(
                [
                    'site_key' => $siteKey,
                    'slug' => $company['slug'],
                ],
                [
                    'name' => $company['name'],
                    'description' => $company['description'] ?? null,
                    'content' => $company['content'] ?? null,
                    'logo' => $company['logo'] ?? null,
                    'url' => $company['url'] ?? null,
                    'display_order' => $index + 1,
                    'status' => ContentStatus::Published,
                ],
            );
        }
    }
}
