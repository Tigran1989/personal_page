<?php

namespace App\Support;

use App\Models\SiteContentSetting;
use Illuminate\Support\Facades\Schema;

class SiteContent
{
    public static function get(): array
    {
        $content = self::defaults();

        if (! Schema::hasTable('site_content_settings')) {
            return $content;
        }

        $setting = SiteContentSetting::query()->where('key', 'main')->first();

        if (is_array($setting?->value)) {
            $content = array_replace_recursive($content, $setting->value);
        }

        return $content;
    }

    public static function save(array $content): void
    {
        SiteContentSetting::query()->updateOrCreate(
            ['key' => 'main'],
            ['value' => $content]
        );
    }

    public static function merge(array $content, array $updates): array
    {
        return array_replace_recursive($content, $updates);
    }

    public static function imageFields(): array
    {
        return [
            'profile_sidebar' => 'Sidebar profile picture',
            'profile_hero' => 'Home profile picture',
        ];
    }

    public static function defaults(): array
    {
        return [
            'site' => [
                'title' => 'Tigran Vardanyan',
                'preloader' => 'Tigran Vardanyan',
                'name' => 'Tigran Vardanyan',
                'designation' => 'WEB & UI DESIGNER',
                'copyright_name' => 'Tigran Vardanyan',
                'credit_name' => 'The_Krishna',
                'credit_url' => 'https://1.envato.market/website-portfolio',
            ],
            'menu' => [
                'home' => 'HOME',
                'about' => 'ABOUT ME',
                'services' => 'SERVICES',
                'portfolio' => 'PORTFOLIO',
                'testimonial' => 'TESTIMONIAL',
                'resume' => 'RESUME',
                'pricing' => 'PRICING PLAN',
                'blog' => 'BLOG',
                'contact' => 'CONTACT',
            ],
            'social' => [
                'facebook' => 'https://www.facebook.com/',
                'instagram' => 'https://www.instagram.com/',
                'x' => 'https://x.com/',
                'behance' => 'https://www.behance.net/',
                'dribbble' => 'https://dribbble.com/',
                'linkedin' => 'https://linkedin.com/',
            ],
            'images' => [
                'profile_sidebar' => 'assets/images/home/profile-img.jpg',
                'profile_hero' => 'assets/images/home/profile-img2.jpg',
            ],
            'hero' => [
                'eyebrow' => "HELLO, I'M",
                'headline' => 'Tigran Vardanyan',
                'typing' => [
                    'WEB DEVELOPER AND UI DESIGNER',
                    'WEB DESIGNER',
                    'FREELANCER',
                    'PHOTOGRAPHER',
                ],
                'description' => 'We appreciate your trust greatly our clients choose us & our products because they know we are the best.',
                'cv_button' => 'Download CV',
                'cv_url' => '#',
                'connect_button' => "Let's Connect",
                'connect_url' => '#',
            ],
            'about' => [
                'panel_title' => 'About ME',
                'headline_html' => "<span>I'm Tigran Vardanyan</span> - a self though & self learned designer <span> based in USA.</span> I started as a financial planner & social media marketer, but now I do mix of everything from <span> Product Design, Photography, Web Design & Graphic Design.</span>",
                'body' => 'I help you build brand for your business at an affordable price. Thousands of clients have procured exceptional results while working with our dedicated team. when an unknown printer took a galley of type and scrambled it to make a type specimen book.',
                'stats' => [
                    ['value' => '3+', 'label' => 'Years of Experience'],
                    ['value' => '99%', 'label' => 'Customers Satisfaction'],
                    ['value' => '82+', 'label' => 'Projects Completed'],
                ],
            ],
            'services' => [
                'panel_title' => 'Our Service',
                'heading_html' => 'Beautiful, functional <span>websites created using the powerful platform.</span> Highly customizable and easily manageable, even with no prior.',
                'items' => [
                    ['title' => 'Interaction Design', 'bullets' => ['Mobile WebApp', 'Research', 'UI/UX Design']],
                    ['title' => 'User Experience', 'bullets' => ['Mobile WebApp', 'Research', 'UI/UX Design']],
                    ['title' => 'Digital Marketing', 'bullets' => ['Mobile WebApp', 'Research', 'UI/UX Design']],
                    ['title' => 'Branding Strategy', 'bullets' => ['Brand Strategy', 'SEO Analytics', 'Social Media']],
                    ['title' => 'Video & Photography', 'bullets' => ['YouTube Video', 'Research', 'UI/UX Design']],
                ],
            ],
            'portfolio' => [
                'panel_title' => 'Our Work',
                'heading_html' => 'These are just a few projects that <span>I personally enjoy the most.</span> I would be glad to show you more.',
                'load_more' => 'Load More',
                'items' => [
                    ['category' => 'CONTENT', 'title' => 'Unique Product Design'],
                    ['category' => 'GALLERY', 'title' => 'Mobile App for Car Rental'],
                    ['category' => 'YT VIDEO', 'title' => 'Product Development'],
                    ['category' => 'HTML VIDEO', 'title' => 'Ecommerce Website UI'],
                    ['category' => 'SOUND CLOUD', 'title' => 'Next Generation'],
                    ['category' => 'SLIDER', 'title' => 'Avtar Yoga Space'],
                ],
            ],
            'testimonials' => [
                'panel_title' => 'Happy Reviews',
                'heading_html' => 'Our clients awesome <span> Testimonials</span>',
                'rating' => '4.8',
                'rating_label' => '650+ Clients Rating',
                'items' => [
                    ['headline' => 'Great Work!', 'body' => 'Ultrices sed sed ut posuere at. Risus urna augue orci malesuada etiam diam enim.', 'name' => 'Olivia Segio', 'studio' => 'Oria Studio'],
                    ['headline' => 'Best Creative Agency!', 'body' => 'Ultrices sed sed ut posuere at. Risus urna augue orci malesuada etiam diam enim.', 'name' => 'Alex Regan', 'studio' => 'Square Agency'],
                    ['headline' => 'Great Work!', 'body' => 'Ultrices sed sed ut posuere at. Risus urna augue orci malesuada etiam diam enim.', 'name' => 'Andrew Lewis', 'studio' => 'Oria Studio'],
                    ['headline' => 'Good Work!', 'body' => 'Ultrices sed sed ut posuere at. Risus urna augue orci malesuada etiam diam enim.', 'name' => 'Mark Daly', 'studio' => 'Oria Studio'],
                    ['headline' => 'Great Work!', 'body' => 'Ultrices sed sed ut posuere at. Risus urna augue orci malesuada etiam diam enim.', 'name' => 'Segio Olivia', 'studio' => 'Oria Studio'],
                    ['headline' => 'Best Creative Agency!', 'body' => 'Ultrices sed sed ut posuere at. Risus urna augue orci malesuada etiam diam enim.', 'name' => 'Devin Mart', 'studio' => 'Oria Studio'],
                ],
            ],
            'resume' => [
                'panel_title' => 'My RESUME',
                'heading_html' => '<span>Designing User-Centered Experiences</span> That Drive Engagement and Satisfaction',
                'education_intro' => 'Amet mauris purus leo mauris consequat elementum. Aliquam in',
                'experience_intro' => 'Lorem ipsum dolor sit amet consectetur. Luctus sit nisi',
                'education' => [
                    ['period' => '2016 - 2018', 'place' => 'Cambridge University', 'title' => 'Master in Design', 'description' => 'A ultricies mattis erat amet ac facilisi. Auctor diam nulla turpis cum duis'],
                    ['period' => '2014 - 2016', 'place' => 'Cambridge University', 'title' => 'Bachelor in Science', 'description' => 'Lorem ipsum dolor sit amet consectetur. Elementum dui fermentum lectus nunc'],
                    ['period' => '2012 - 2014', 'place' => 'Cambridge University', 'title' => 'Master in Design', 'description' => 'Lorem ipsum dolor sit amet consectetur. Felis cum commodo nunc gravida'],
                ],
                'experience' => [
                    ['company' => 'Envato', 'period' => '2024 - Current', 'title' => 'Lead Design Team', 'description' => 'Lorem ipsum dolor sit amet consectetur. Sed dolor neque sit aliquam dictum'],
                    ['company' => 'Apple', 'period' => '2020 - 2024', 'title' => 'Senior Design & Development', 'description' => 'Lorem ipsum dolor sit amet consectet. Blandit diam auctor malesuada orci'],
                    ['company' => 'Twitter', 'period' => '2015 - 2020', 'title' => 'Junior Design & Development', 'description' => 'Lorem ipsum dolor sit amet consectetur. Commodo fames ornare vitae integer'],
                ],
            ],
            'skills' => [
                'design_intro' => 'Cursus lacinia sit nec nam commodo. Ultrices ullamcorper vulputate',
                'coding_intro' => 'Ultrices nulla felis aliquam ornare volutpat. Et blandit',
                'languages_intro' => 'Neque tincidunt diam varius sit purus gravida rutrum semper',
                'software_intro' => 'Eget in aliquam tristique orci id duis id. In scelerisque commodo',
                'interests_intro' => 'Risus ac dictumst lorem aliquet tellus ut sagittis id. Feugiat',
                'design' => [
                    ['name' => 'Web Design', 'value' => '92'],
                    ['name' => 'Print Design', 'value' => '70'],
                    ['name' => 'Logo Design', 'value' => '85'],
                    ['name' => 'Graphic Design', 'value' => '90'],
                ],
                'coding' => [
                    ['name' => 'JavaScript', 'value' => '85'],
                    ['name' => 'PHP', 'value' => '90'],
                    ['name' => 'HTML/CSS', 'value' => '95'],
                    ['name' => 'Smarty/Twig', 'value' => '70'],
                    ['name' => 'WORDPRESS', 'value' => '88'],
                    ['name' => 'Perl', 'value' => '50'],
                ],
                'languages' => [
                    ['name' => 'English', 'value' => '90'],
                    ['name' => 'Italian', 'value' => '65'],
                    ['name' => 'Hindi', 'value' => '80'],
                    ['name' => 'German', 'value' => '55'],
                    ['name' => 'Urdu', 'value' => '75'],
                    ['name' => 'French', 'value' => '60'],
                ],
                'software' => [
                    ['name' => 'Illustrator', 'value' => '79'],
                    ['name' => 'Photoshop', 'value' => '92'],
                    ['name' => 'Figma', 'value' => '85'],
                    ['name' => 'XD', 'value' => '80'],
                ],
                'interests' => [
                    ['title' => 'Soccer', 'description' => 'Eget ultricies vitae orci justo tempus. Posuere volutpat ullamcorper egestas eget.'],
                    ['title' => 'Camping', 'description' => 'Quis maecenas consectetur auctor tristique. Eu non sit tellus vitae enim sapien.'],
                    ['title' => 'Gaming', 'description' => 'Faucibus faucibus interdum a mi habitasse dapibus gravida. Vulputate phasellus ultrices.'],
                    ['title' => 'Music', 'description' => 'Sit vivamus iaculis semper ante non arcu egestas adipiscing at tortor amet ut.'],
                ],
            ],
            'pricing' => [
                'panel_title' => 'Pricing plan',
                'heading_html' => 'Special offer! <span>Choose you pack today</span>',
                'description' => 'Offers a unified platform that fosters innovation while providing',
                'button' => 'Choose Plan',
                'plans' => [
                    [
                        'name' => 'Basic',
                        'price' => '25$',
                        'period' => '/month',
                        'features' => [
                            ['label' => 'Web Development', 'included' => true],
                            ['label' => 'Mobile Development', 'included' => true],
                            ['label' => 'Advertising', 'included' => false],
                            ['label' => 'Graphic Design', 'included' => false],
                            ['label' => 'Project Management', 'included' => false],
                        ],
                    ],
                    [
                        'name' => 'Gold',
                        'price' => '125$',
                        'period' => '/month',
                        'features' => [
                            ['label' => 'Web Development', 'included' => true],
                            ['label' => 'Mobile Development', 'included' => true],
                            ['label' => 'Advertising', 'included' => true],
                            ['label' => 'Graphic Design', 'included' => true],
                            ['label' => 'Project Management', 'included' => true],
                        ],
                    ],
                    [
                        'name' => 'Standard',
                        'price' => '75$',
                        'period' => '/month',
                        'features' => [
                            ['label' => 'Web Development', 'included' => true],
                            ['label' => 'Mobile Development', 'included' => true],
                            ['label' => 'Advertising', 'included' => true],
                            ['label' => 'Graphic Design', 'included' => false],
                            ['label' => 'Project Management', 'included' => false],
                        ],
                    ],
                ],
            ],
            'blog' => [
                'panel_title' => 'Latest News',
                'heading_html' => 'IT solutions blog your <span>source for success</span>',
                'description' => 'Neque purus tempus consectetur senectus ultrices pretium. Nunc in',
                'read_more' => 'READ MORE',
                'load_more' => 'Load More',
                'posts' => [
                    ['date' => 'APRIL 25, 2026 - DEVELOPMENT', 'title' => 'Does My Website Need a Blog?'],
                    ['date' => 'APRIL 20, 2026 - DESIGN', 'title' => 'SEO Implements in Real Estate Website'],
                    ['date' => 'APRIL 12, 2026 - MARKETING', 'title' => '5 Web Design Tools & Software Apps'],
                    ['date' => 'APRIL 22, 2026 - DEVELOPMENT', 'title' => 'Best 10 App for Digital Transformation'],
                    ['date' => 'APRIL 15, 2026 - DEVELOPMENT', 'title' => "You're Still Not Using Digital Tools?"],
                    ['date' => 'APRIL 10, 2026 - DESIGN', 'title' => '8 Effective Inbound Marketing Examples'],
                ],
            ],
            'contact' => [
                'panel_title' => 'Contact me',
                'heading_html' => 'Connect for <span>Innovative Solutions </span> and <span>Digital Success</span>',
                'description' => 'Neque purus tempus consectetur senectus ultrices pretium. Nunc in',
                'email_label' => 'EMAIL',
                'email' => 'hello@smith.com',
                'phone_label' => 'PHONE',
                'phone' => '+1 786 234 8899',
                'form_heading_html' => 'Send us a <span>Message </span>',
                'form_description' => 'Give us a chance to serve and bring magic to your brand.',
                'name_placeholder' => 'Enter Name',
                'email_placeholder' => 'Enter Email Address',
                'interest_label' => "I'm interested in:",
                'budget_label' => 'My budget is:',
                'request_label' => 'Your Request:',
                'request_placeholder' => 'Write here',
                'submit_button' => 'Submit Now',
                'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11661.278162829134!2d-76.16113884753138!3d43.0557465765357!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89d9f3add89232d3%3A0x516c4febad79a023!2sNear%20Northeast%2C%20Syracuse%2C%20NY%2013203%2C%20USA!5e0!3m2!1sen!2sin!4v1704092010021!5m2!1sen!2sin',
                'interest_options' => [
                    ['value' => 'website', 'label' => 'Website Design'],
                    ['value' => 'branding', 'label' => 'Branding'],
                    ['value' => 'marketing', 'label' => 'Digital Marketing'],
                ],
                'budget_options' => [
                    ['value' => '500', 'label' => '$500 - $1,000'],
                    ['value' => '1000', 'label' => '$1,000 - $5,000'],
                    ['value' => '5000', 'label' => '$5,000+'],
                ],
            ],
        ];
    }
}
