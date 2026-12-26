<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('section')->default('company_info'); // company_info, help_support, customer_care, legal
                $table->longText('content')->nullable();
                $table->integer('order_num')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        $now = now();
        $site = 'FaizansBD.com';

        $defaultPages = [
            // Company Info
            [
                'slug' => 'about-us',
                'title' => 'About Us',
                'section' => 'company_info',
                'order_num' => 1,
                'content' => "<h3>Welcome to {$site}</h3><p>{$site} is your trusted online shopping destination in Bangladesh for fashion, lifestyle, beauty, and everyday essentials. We bring authentic, trendy products right to your doorstep with fast delivery and Cash on Delivery nationwide.</p><ul><li>100% genuine and quality-checked products</li><li>Fast delivery inside Dhaka (1-2 days) and outside Dhaka (2-4 days)</li><li>Friendly customer support and hassle-free returns</li></ul>",
            ],
            [
                'slug' => 'fashion-blogger',
                'title' => 'Fashion Blogger',
                'section' => 'company_info',
                'order_num' => 2,
                'content' => "<h3>Fashion Blogger & Creator Program</h3><p>Love styling outfits or reviewing beauty & lifestyle products? Collaborate with {$site} to get exclusive early access to new collections, campaign offers, and creator rewards.</p><p>Send your social media handles (Facebook, Instagram, YouTube, TikTok) to our team through the Contact Us page to join.</p>",
            ],
            [
                'slug' => 'social-responsibility',
                'title' => 'Social Responsibility',
                'section' => 'company_info',
                'order_num' => 3,
                'content' => "<h3>Our Social Responsibility</h3><p>At {$site}, we believe responsible business creates lasting positive impact. We work with ethical suppliers, reduce unnecessary plastic packaging, and support local communities across Bangladesh.</p>",
            ],
            [
                'slug' => 'careers',
                'title' => 'Careers',
                'section' => 'company_info',
                'order_num' => 4,
                'content' => "<h3>Careers at {$site}</h3><p>We are always looking for passionate people in e-commerce operations, digital marketing, customer care, design, and logistics. Reach out to us via the Contact Us page with your CV and preferred role.</p>",
            ],

            // Help & Support (No VIP!)
            [
                'slug' => 'shipping-info',
                'title' => 'Shipping Info',
                'section' => 'help_support',
                'order_num' => 1,
                'content' => "<h3>Shipping & Delivery Information</h3><ul><li><strong>Inside Dhaka:</strong> TK 60 (1–2 business days)</li><li><strong>Outside Dhaka:</strong> TK 120 (2–4 business days)</li><li><strong>Free Shipping:</strong> Available on orders of TK 2,000 or more</li></ul><p>Orders placed before 3:00 PM are typically processed the same business day. Delivery times may vary slightly during public holidays or extreme weather.</p>",
            ],
            [
                'slug' => 'returns',
                'title' => 'Returns',
                'section' => 'help_support',
                'order_num' => 2,
                'content' => "<h3>Easy 7-Day Return Policy</h3><p>If you receive a damaged, defective, or wrong item, you can request a return or exchange within <strong>7 days</strong> of delivery.</p><ul><li>Items must be unused, unwashed, and in original packaging with tags intact.</li><li>Share your order number and a clear photo/video of the issue with our support team.</li><li>Once approved, our courier will arrange pickup or guide you on returning the parcel.</li></ul>",
            ],
            [
                'slug' => 'refund',
                'title' => 'Refund',
                'section' => 'help_support',
                'order_num' => 3,
                'content' => "<h3>Refund Policy</h3><p>After your returned item passes our quality inspection, refunds are processed within <strong>3–7 business days</strong>.</p><ul><li>bKash / Nagad / Rocket orders are refunded to the same mobile wallet.</li><li>Card / bank payments are refunded to the original payment method.</li><li>Cash on Delivery orders can be refunded via bKash, Nagad, or bank transfer.</li></ul>",
            ],
            [
                'slug' => 'how-to-order',
                'title' => 'How To Order',
                'section' => 'help_support',
                'order_num' => 4,
                'content' => "<h3>How To Place An Order</h3><ol><li>Browse categories or use the search bar to find your favorite product.</li><li>Select your preferred color, size, and quantity.</li><li>Click <strong>Add to Bag</strong> to continue shopping or <strong>Buy Now</strong> to go straight to checkout.</li><li>Enter your name, mobile number, and full delivery address.</li><li>Choose Cash on Delivery or online payment and click <strong>Place Order Now</strong>.</li></ol>",
            ],
            [
                'slug' => 'how-to-track',
                'title' => 'How To Track',
                'section' => 'help_support',
                'order_num' => 5,
                'content' => "<h3>Track Your Order</h3><p>Once your order is confirmed and handed over to our courier partner, you will receive SMS/phone updates with your tracking details.</p><p>If you need a live status update on your parcel, please contact our support team with your <strong>Order Number</strong> and registered mobile number.</p>",
            ],
            [
                'slug' => 'size-guide',
                'title' => 'Size Guide',
                'section' => 'help_support',
                'order_num' => 6,
                'content' => "<h3>Size Guide (CM)</h3><table><thead><tr><th>Size</th><th>Bust / Chest (cm)</th><th>Waist (cm)</th><th>Hip (cm)</th></tr></thead><tbody><tr><td>XS</td><td>82–86</td><td>62–66</td><td>87–91</td></tr><tr><td>S</td><td>86–90</td><td>66–70</td><td>91–95</td></tr><tr><td>M</td><td>90–94</td><td>70–74</td><td>95–99</td></tr><tr><td>L</td><td>94–100</td><td>74–80</td><td>99–105</td></tr><tr><td>XL</td><td>100–106</td><td>80–86</td><td>105–111</td></tr></tbody></table><p>Measurements may vary by 1–3 cm depending on fabric and fit style.</p>",
            ],

            // Customer Care (No Bonus Point!)
            [
                'slug' => 'contact-us',
                'title' => 'Contact Us',
                'section' => 'customer_care',
                'order_num' => 1,
                'content' => "<h3>Contact Our Support Team</h3><p>We are happy to help with product inquiries, orders, returns, and feedback.</p><ul><li><strong>Phone / WhatsApp:</strong> Available from our store header/settings</li><li><strong>Email:</strong> Reach us anytime for order support</li><li><strong>Support Hours:</strong> Saturday – Thursday, 10:00 AM – 8:00 PM (BST)</li></ul>",
            ],
            [
                'slug' => 'payment-method',
                'title' => 'Payment Method',
                'section' => 'customer_care',
                'order_num' => 2,
                'content' => "<h3>Accepted Payment Methods</h3><ul><li><strong>Cash on Delivery (COD):</strong> Pay in cash when your parcel arrives at your doorstep anywhere in Bangladesh.</li><li><strong>bKash:</strong> Fast and secure mobile wallet payment.</li><li><strong>Nagad:</strong> Instant digital payment.</li><li><strong>Rocket (DBBL):</strong> Convenient mobile banking checkout.</li><li><strong>Visa / Mastercard / SSLCommerz:</strong> Encrypted card and online banking payments.</li></ul>",
            ],
            [
                'slug' => 'faq',
                'title' => 'FAQ',
                'section' => 'customer_care',
                'order_num' => 3,
                'content' => "<h3>Frequently Asked Questions</h3><p><strong>Q: Do you offer Cash on Delivery?</strong><br>Yes! Cash on Delivery is available across Bangladesh.</p><p><strong>Q: How long does delivery take?</strong><br>Inside Dhaka takes 1–2 business days, and outside Dhaka takes 2–4 business days.</p><p><strong>Q: Can I return a damaged or wrong product?</strong><br>Yes, within 7 days of receiving your order. Please see our Returns page for details.</p><p><strong>Q: Are your products original?</strong><br>Yes, every product undergoes quality verification before dispatch.</p>",
            ],

            // Legal / Bottom Footer Row
            [
                'slug' => 'privacy-center',
                'title' => 'Privacy Center',
                'section' => 'legal',
                'order_num' => 1,
                'content' => "<h3>Privacy Center</h3><p>Your privacy matters to us. We collect only the information needed to process orders, provide delivery updates, and improve your shopping experience. You can request updates or deletion of your personal data by contacting our support team.</p>",
            ],
            [
                'slug' => 'privacy-cookie-policy',
                'title' => 'Privacy & Cookie Policy',
                'section' => 'legal',
                'order_num' => 2,
                'content' => "<h3>Privacy & Cookie Policy</h3><p>{$site} uses essential cookies and browser storage (such as your shopping bag and wishlist) to deliver a smooth shopping experience. We never sell your personal information to third parties.</p>",
            ],
            [
                'slug' => 'terms-conditions',
                'title' => 'Terms & Conditions',
                'section' => 'legal',
                'order_num' => 3,
                'content' => "<h3>Terms & Conditions</h3><p>By placing an order on {$site}, you agree to provide accurate delivery and contact details. Product colors may vary slightly due to screen settings and lighting. Prices and promotional offers may change without prior notice.</p>",
            ],
            [
                'slug' => 'marketplace-ip-rules',
                'title' => 'Marketplace IP Rules',
                'section' => 'legal',
                'order_num' => 4,
                'content' => "<h3>Marketplace Intellectual Property Rules</h3><p>We respect trademarks, copyrights, and brand rights. Counterfeit or unauthorized infringing listings are strictly prohibited on our platform.</p>",
            ],
            [
                'slug' => 'ip-notice',
                'title' => 'IP Notice',
                'section' => 'legal',
                'order_num' => 5,
                'content' => "<h3>Intellectual Property Notice</h3><p>All site content, branding, logos, text, and graphics belong to {$site} or their respective owners. Unauthorized copying or commercial reuse is prohibited.</p>",
            ],
            [
                'slug' => 'imprint',
                'title' => 'Imprint',
                'section' => 'legal',
                'order_num' => 6,
                'content' => "<h3>Imprint</h3><p>This online storefront is operated in Bangladesh. For official correspondence, business inquiries, or legal notices, please reach us using the contact details listed on our Contact Us page.</p>",
            ],
            [
                'slug' => 'ad-choice',
                'title' => 'Ad Choice',
                'section' => 'legal',
                'order_num' => 7,
                'content' => "<h3>Ad Choice</h3><p>We may show relevant promotions and product recommendations based on browsing preferences. You can manage cookies anytime through your browser settings.</p>",
            ],
        ];

        foreach ($defaultPages as $page) {
            DB::table('pages')->updateOrInsert(
                ['slug' => $page['slug']],
                array_merge($page, [
                    'status' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
